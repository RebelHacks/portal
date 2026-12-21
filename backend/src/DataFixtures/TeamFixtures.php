<?php

namespace App\DataFixtures;

use App\Entity\Application;
use App\Entity\Hackathon;
use App\Entity\Team;
use App\Entity\TeamMember;
use App\Entity\Track;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

// "ZZ Test Team 01" to "25", each with a leader and one member, spread across the tracks and seated around AEB's first floor.
class TeamFixtures extends Fixture implements DependentFixtureInterface
{
    // The last table number in each place. Which rooms really hold teams isn't settled; this is only for testing.
    private const LAST_TABLE = [
        'Flexatorium 130' => 11,
        'Collaboratorium 100' => 15,
        'Classroom 140' => 18,
        'Classroom 145' => 21,
        'Flexible Classroom 150' => 23,
        'Corridor 110' => 25,
    ];

    public function load(ObjectManager $manager): void
    {
        $hackathon = $this->getReference(HackathonFixtures::HACKATHON, Hackathon::class);

        for ($i = 1; $i <= UserFixtures::TEST_TEAM_COUNT; $i++) {
            $trackName = HackathonFixtures::TRACKS[$i % count(HackathonFixtures::TRACKS)];
            $track = $this->getReference('track_' . $trackName, Track::class);

            $team = (new Team())
                ->setHackathon($hackathon)
                ->setName(sprintf('ZZ Test Team %02d', $i))
                ->setTrack($track)
                ->setLocation(self::locationOf($i))
                ->setTableNumber((string) $i)
                ->setInviteCode(bin2hex(random_bytes(8)));
            $manager->persist($team);
            $this->addReference(self::teamReference($i), $team);

            $allBeginners = true;
            foreach (['lead', 'member'] as $kind) {
                $application = $this->getReference(UserFixtures::applicationReference($i, $kind), Application::class);
                $allBeginners = $allBeginners && $application->isBeginner();

                $member = (new TeamMember())
                    ->setApplication($application);
                $team->addMember($member);
                $manager->persist($member);

                if ($kind === 'lead') {
                    $team->setLeader($member);
                }
            }

            // The rule the app follows too: anyone who's been before keeps the team out of Beginner.
            if ($track->isBeginnersOnly() && !$allBeginners) {
                $team->setTrack($track->getFallbackTrack());
            }
        }

        $manager->flush();
    }

    private static function locationOf(int $table): string
    {
        foreach (self::LAST_TABLE as $location => $last) {
            if ($table <= $last) {
                return $location;
            }
        }

        return array_key_last(self::LAST_TABLE);
    }

    public static function teamReference(int $team): string
    {
        return sprintf('team_%02d', $team);
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
