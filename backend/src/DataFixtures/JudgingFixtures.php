<?php

namespace App\DataFixtures;

use App\Entity\Criterion;
use App\Entity\Hackathon;
use App\Entity\JudgingRound;
use App\Entity\Panel;
use App\Entity\PanelAssignment;
use App\Entity\PanelJudge;
use App\Entity\Team;
use App\Entity\User;
use App\Enum\JudgingGroup;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

// A full judging day for the test teams: two rounds for each half, judges in pairs that change every
// round, and every team visited three times by six different judges. Nothing is scored yet.
// The schedule is only valid, not well planned: it ignores how far the judges walk.
class JudgingFixtures extends Fixture implements DependentFixtureInterface
{
    // Rounds 1 and 2 judge group A, the lower table numbers. Rounds 3 and 4 judge group B.
    private const ROUNDS = [1 => JudgingGroup::A, 2 => JudgingGroup::A, 3 => JudgingGroup::B, 4 => JudgingGroup::B];
    private const LAST_GROUP_A_TABLE = 13;
    private const VISITS_PER_TEAM = 3;
    private const TEAMS_PER_PAIR = 2;

    // The draft rubric, until the organizers confirm the real one.
    private const CRITERIA = [
        'Technical difficulty' => 'How hard was this to build in 24 hours?',
        'Creativity' => 'Is the idea or the approach new?',
        'Completeness' => 'Does the demo work end to end?',
        'Presentation' => 'Could they explain it?',
    ];

    public function load(ObjectManager $manager): void
    {
        $hackathon = $this->getReference(HackathonFixtures::HACKATHON, Hackathon::class);

        // per team: how many visits it still needs, and the judges who have seen it
        $needs = array_fill(1, UserFixtures::TEST_TEAM_COUNT, self::VISITS_PER_TEAM);
        $seenBy = array_fill(1, UserFixtures::TEST_TEAM_COUNT, []);

        foreach (self::ROUNDS as $number => $group) {
            $round = (new JudgingRound())
                ->setHackathon($hackathon)
                ->setNumber($number)
                ->setName('Round ' . $number)
                ->setTeamGroup($group);
            $manager->persist($round);

            $teams = $group === JudgingGroup::A
                ? range(1, self::LAST_GROUP_A_TABLE)
                : range(self::LAST_GROUP_A_TABLE + 1, UserFixtures::TEST_TEAM_COUNT);
            $roundsLeft = count(array_filter(array_keys(self::ROUNDS, $group), fn (int $other) => $other >= $number));
            // spread a group's visits evenly over its rounds
            $quota = (int) ceil(array_sum(array_intersect_key($needs, array_flip($teams))) / $roundsLeft);

            $visits = $this->visits(self::pairs($number - 1), $teams, $quota, $needs, $seenBy);

            foreach ($visits as $i => ['judges' => $judges, 'teams' => $visited]) {
                $panel = (new Panel())
                    ->setRound($round)
                    ->setName('Pair ' . ($i + 1));
                $manager->persist($panel);

                foreach ($judges as $judge) {
                    $manager->persist((new PanelJudge())
                        ->setPanel($panel)
                        ->setJudge($this->getReference('judge_' . $judge, User::class)));
                }
                foreach ($visited as $position => $team) {
                    $manager->persist((new PanelAssignment())
                        ->setPanel($panel)
                        ->setPosition($position)
                        ->setTeam($this->getReference(TeamFixtures::teamReference($team), Team::class)));
                }
            }
        }

        if (array_sum($needs) > 0) {
            throw new \LogicException('The sample schedule left a team with fewer than three visits.');
        }

        $order = 0;
        foreach (self::CRITERIA as $name => $description) {
            $manager->persist((new Criterion())
                ->setHackathon($hackathon)
                ->setName($name)
                ->setDescription($description)
                ->setMaxScore(5)
                ->setSortOrder($order++));
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [TeamFixtures::class];
    }

    /**
     * The judges in pairs, different in every round: the way a round-robin tournament is drawn.
     * One judge stays put and the rest move one seat round the table each round.
     *
     * @return list<array{int, int}>
     */
    private static function pairs(int $rotation): array
    {
        $fixed = UserFixtures::JUDGE_COUNT;
        $others = range(1, $fixed - 1);
        $others = array_merge(array_slice($others, $rotation), array_slice($others, 0, $rotation));

        $pairs = [[$fixed, $others[0]]];
        for ($i = 1; $i <= intdiv(count($others), 2); $i++) {
            $pairs[] = [$others[$i], $others[count($others) - $i]];
        }

        return $pairs;
    }

    /**
     * Gives each pair up to two teams. A team is never in two places at once, and no judge sees a team twice.
     * Pairs left with no team sit the round out.
     *
     * @param list<array{int, int}> $pairs
     * @param list<int>             $teams
     * @param array<int, int>       $needs
     * @param array<int, list<int>> $seenBy
     *
     * @return list<array{judges: array{int, int}, teams: array<int, int>}>
     */
    private function visits(array $pairs, array $teams, int $quota, array &$needs, array &$seenBy): array
    {
        $visits = array_map(fn (array $judges) => ['judges' => $judges, 'teams' => []], $pairs);

        for ($position = 1; $position <= self::TEAMS_PER_PAIR; $position++) {
            $busy = [];
            foreach ($visits as &$visit) {
                foreach ($teams as $team) {
                    if ($quota === 0) {
                        break 3;
                    }
                    $free = $needs[$team] > 0
                        && !\in_array($team, $busy, true)
                        && array_intersect($visit['judges'], $seenBy[$team]) === [];
                    if (!$free) {
                        continue;
                    }

                    $visit['teams'][$position] = $team;
                    $busy[] = $team;
                    $seenBy[$team] = array_merge($seenBy[$team], $visit['judges']);
                    $needs[$team]--;
                    $quota--;
                    break;
                }
            }
            unset($visit);
        }

        // a pair's visits are numbered from 1 with no gaps
        $visits = array_map(fn (array $visit) => [
            'judges' => $visit['judges'],
            'teams' => $visit['teams'] === [] ? [] : array_combine(range(1, count($visit['teams'])), $visit['teams']),
        ], $visits);

        return array_values(array_filter($visits, fn (array $visit) => $visit['teams'] !== []));
    }
}
