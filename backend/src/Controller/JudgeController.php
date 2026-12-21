<?php

namespace App\Controller;

use App\Entity\Criterion;
use App\Entity\Hackathon;
use App\Entity\JudgingRound;
use App\Entity\Panel;
use App\Entity\PanelAssignment;
use App\Entity\PanelJudge;
use App\Entity\ScheduleItem;
use App\Entity\Submission;
use App\Entity\Team;
use App\Entity\User;
use App\Service\CurrentHackathon;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// A judge's pages. They read the judging tables; scoring isn't built yet. access_control keeps /judge to ROLE_JUDGE.
#[Route('/judge')]
class JudgeController extends AbstractController
{
    public function __construct(
        private CurrentHackathon $currentHackathon,
        #[Autowire('%app.judge_pages_open%')]
        private bool $open,
    ) {
    }

    #[Route('', name: 'app_judge', methods: ['GET'])]
    public function home(EntityManagerInterface $em): Response
    {
        $hackathon = $this->currentHackathon->get();

        // Until the judging pages open, a judge sees the event's details and nothing else.
        return $this->render($this->open ? 'judge/home.html.twig' : 'judge/closed.html.twig', [
            'hackathon' => $hackathon,
            'judging' => $hackathon ? $this->judgingOnSchedule($hackathon, $em) : null,
            'stops' => $this->open && $hackathon ? $this->itinerary($hackathon, $em) : [],
        ]);
    }

    // The judge's itinerary: each round's partner and the teams to visit, in order.
    #[Route('/teams', name: 'app_judge_teams', methods: ['GET'])]
    public function teams(EntityManagerInterface $em): Response
    {
        $hackathon = $this->currentHackathon->get();

        return $this->render('judge/teams.html.twig', [
            'hackathon' => $hackathon,
            'stops' => $hackathon ? $this->itinerary($hackathon, $em) : [],
        ]);
    }

    // TODO: criteria from the criterion table; saving writes score rows.
    #[Route('/score/{team}', name: 'app_judge_score', methods: ['GET', 'POST'])]
    public function score(Team $team): Response
    {
        return $this->render('judge/score.html.twig', [
            'hackathon' => $this->currentHackathon->get(),
            'team' => $team,
        ]);
    }

    // What the judge's teams wrote about their projects, in visiting order, with the rubric beside it.
    #[Route('/submissions', name: 'app_judge_submissions', methods: ['GET'])]
    public function submissions(EntityManagerInterface $em): Response
    {
        $hackathon = $this->currentHackathon->get();
        $visits = [];
        $criteria = [];

        if ($hackathon !== null) {
            $visits = $em->createQueryBuilder()
                ->select('a', 'p', 'r', 't')
                ->from(PanelAssignment::class, 'a')
                ->join('a.panel', 'p')
                ->join('p.round', 'r')
                ->join('a.team', 't')
                ->join(PanelJudge::class, 'pj', 'WITH', 'pj.panel = p')
                ->andWhere('pj.judge = :judge')->setParameter('judge', $this->getUser())
                ->andWhere('r.hackathon = :hackathon')->setParameter('hackathon', $hackathon)
                ->orderBy('r.number')->addOrderBy('a.position')
                ->getQuery()->getResult();
            $criteria = $em->getRepository(Criterion::class)->findBy(['hackathon' => $hackathon], ['sortOrder' => 'ASC']);
        }

        // one lookup for every team's write-up
        $submissions = [];
        $teams = array_map(fn (PanelAssignment $visit) => $visit->getTeam(), $visits);
        foreach ($em->getRepository(Submission::class)->findBy(['team' => $teams]) as $submission) {
            $submissions[$submission->getTeam()->getId()] = $submission;
        }

        return $this->render('judge/submissions.html.twig', [
            'hackathon' => $hackathon,
            'visits' => $visits,
            'submissions' => $submissions,
            'criteria' => $criteria,
        ]);
    }

    /** @return list<array{round: JudgingRound, partners: list<User>, visits: list<PanelAssignment>}> in round order */
    private function itinerary(Hackathon $hackathon, EntityManagerInterface $em): array
    {
        $panels = $em->createQueryBuilder()
            ->select('p', 'r')
            ->from(Panel::class, 'p')
            ->join('p.round', 'r')
            ->join(PanelJudge::class, 'pj', 'WITH', 'pj.panel = p')
            ->andWhere('pj.judge = :judge')->setParameter('judge', $this->getUser())
            ->andWhere('r.hackathon = :hackathon')->setParameter('hackathon', $hackathon)
            ->orderBy('r.number')
            ->getQuery()->getResult();

        $stops = [];
        foreach ($panels as $panel) {
            $partners = [];
            foreach ($em->getRepository(PanelJudge::class)->findBy(['panel' => $panel]) as $seat) {
                if ($seat->getJudge() !== $this->getUser()) {
                    $partners[] = $seat->getJudge();
                }
            }
            $stops[] = [
                'round' => $panel->getRound(),
                'partners' => $partners,
                'visits' => $em->getRepository(PanelAssignment::class)->findBy(['panel' => $panel], ['position' => 'ASC']),
            ];
        }

        return $stops;
    }

    // When judging is, from the schedule. The schedule has no kinds, so it goes by the item's title.
    private function judgingOnSchedule(Hackathon $hackathon, EntityManagerInterface $em): ?ScheduleItem
    {
        return $em->getRepository(ScheduleItem::class)->findOneBy(['hackathon' => $hackathon, 'title' => 'Judging']);
    }
}
