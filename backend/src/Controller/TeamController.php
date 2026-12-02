<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\Track;
use App\Repository\TeamRepository;
use App\Service\CurrentHackathon;
use App\Service\Me;
use App\Entity\TeamMember;
use App\Entity\TeamInvite;
use App\Enum\InviteStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// A hacker's team pages. Reads are real; writes are stubbed (see the TODOs) until the team work lands.
class TeamController extends AbstractController
{
    public function __construct(
        private CurrentHackathon $currentHackathon,
        private Me $me,
    ) {
    }

    // Your team, or how to get one.
    #[Route('/team', name: 'app_team', methods: ['GET'])]
    public function team(Request $request, TeamRepository $teams): Response
    {
        $hackathon = $this->currentHackathon->get();
        $team = $this->me->team();
        $perPage = 10;
        $page = max(1, $request->query->getInt('page', 1));
        $total = 0;
        $openTeams = [];

        if ($hackathon !== null && $team === null) {
            $total = $teams->countOpenAtHackathon($hackathon);

            // Keep stale or manually entered page numbers within the available range.
            $lastPage = max(1, (int) ceil($total / $perPage));
            $page = min($page, $lastPage);

            $openTeams = $teams->findOpenAtHackathon(
                $hackathon,
                $page,
                $perPage,
            );
        }

        return $this->render($team ? 'team/team.html.twig' : 'team/none.html.twig', [
            'hackathon' => $hackathon,
            'application' => $this->me->application(),
            'team' => $team,
            'leads' => $this->me->leadsTeam(),
            'counts' => $hackathon ? $teams->countByTrack($hackathon) : [],
            // TODO: the looking-for-a-team list, paged.
            'looking' => [],
            'openTeams' => $openTeams,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
        ]);
    }

    // TODO: creates the team and its leader in one transaction (see the design doc's Teams section).
    #[Route('/team/new', name: 'app_team_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        return $this->render('team/new.html.twig', [
            'hackathon' => $this->currentHackathon->get(),
        ]);
    }

    // Invites you sent (leader) or received (no team).
    #[Route('/team/invites', name: 'app_team_invites', methods: ['GET'])]
    public function invites(EntityManagerInterface $em): Response
    {
        $hackathon = $this->currentHackathon->get();
        $team = $this->me->team();
        $application = $this->me->application();
        $leads = $this->me->leadsTeam();
        $invites = [];

        if ($hackathon !== null && $application !== null) {
            $query = $em->getRepository(TeamInvite::class)
                ->createQueryBuilder('invite')
                ->join('invite.team', 'team')
                ->addSelect('team')
                ->join('invite.invitee', 'application')
                ->addSelect('application')
                ->join('application.user', 'user')
                ->addSelect('user')
                ->andWhere('team.hackathon = :hackathon')
                ->andWhere('application.hackathon = :hackathon')
                // Keep completed invitations in the database, but hide them from the active list.
                ->andWhere('invite.status = :status')
                ->setParameter('hackathon', $hackathon)
                ->setParameter('status', InviteStatus::Pending)
                ->orderBy('invite.createdAt', 'DESC')
                ->addOrderBy('invite.id', 'DESC');

            if ($team !== null && $leads) {
                $query->andWhere('invite.team = :team')
                    ->setParameter('team', $team);

                $invites = $query->getQuery()->getResult();
            } elseif ($team === null) {
                $query->andWhere('invite.invitee = :application')
                    ->setParameter('application', $application);

                $invites = $query->getQuery()->getResult();
            }
        }

        return $this->render('team/invites.html.twig', [
            'hackathon' => $hackathon,
            'team' => $team,
            'leads' => $leads,
            'invites' => $invites,
        ]);
    }

    // Every track with its live count. Leaders pick here.
    #[Route('/team/tracks', name: 'app_tracks', methods: ['GET'])]
    public function tracks(TeamRepository $teams, EntityManagerInterface $em): Response
    {
        $hackathon = $this->currentHackathon->get();
        $tracks = $hackathon ? $em->getRepository(Track::class)->findBy(['hackathon' => $hackathon], ['id' => 'ASC']) : [];

        return $this->render('team/tracks.html.twig', [
            'hackathon' => $hackathon,
            'tracks' => $tracks,
            'counts' => $hackathon ? $teams->countByTrack($hackathon) : [],
            'team' => $this->me->team(),
            'leads' => $this->me->leadsTeam(),
        ]);
    }

    // Everyone's teams, with counts per track.
    #[Route('/teams', name: 'app_teams', methods: ['GET'])]
    public function teams(Request $request, TeamRepository $teams, EntityManagerInterface $em): Response
    {
        $hackathon = $this->currentHackathon->get();
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = 10;

        return $this->render('team/all.html.twig', [
            'hackathon' => $hackathon,
            'teams' => $hackathon ? $teams->findAtHackathon($hackathon, $page, $perPage) : [],
            'total' => $hackathon ? $teams->countAtHackathon($hackathon) : 0,
            'page' => $page,
            'perPage' => $perPage,
            'tracks' => $hackathon ? $em->getRepository(Track::class)->findBy(['hackathon' => $hackathon], ['id' => 'ASC']) : [],
            'counts' => $hackathon ? $teams->countByTrack($hackathon) : [],
            'mine' => $this->me->team(),
        ]);
    }

    // Join a team from its invite link. TODO: the Beginner gate, the size check, the join itself.
    #[Route('/join/{code}', name: 'app_team_join', methods: ['GET', 'POST'])]
    public function join(string $code, TeamRepository $teams): Response
    {
        $team = $teams->findOneBy(['inviteCode' => $code]);
        if ($team === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('team/join.html.twig', [
            'hackathon' => $this->currentHackathon->get(),
            'team' => $team,
        ]);
    }


    // CHANGES MADEEE AHHHH
    // Resolve the team from the signed-in person so a submitted team ID
    // cannot grant control over another team.
    private function requireTeamLeader(): Team
    {
        $team = $this->me->team();

        if ($team === null || !$this->me->leadsTeam()) {
            throw $this->createAccessDeniedException(
                'Only the team leader can manage this team.'
            );
        }

        return $team;
    }

    #[Route('/team/members/{id}/leader', name: 'app_team_make_leader', methods: ['POST'])]
    public function makeLeader(
        int $id,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $team = $this->requireTeamLeader();

        if (!$this->isCsrfTokenValid(
            'team_make_leader_'.$id,
            $request->request->getString('_token'),
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $member = $em->getRepository(TeamMember::class)->find($id);

        if ($member === null || $member->getTeam() !== $team) {
            throw $this->createNotFoundException('Team member not found.');
        }

        if ($member === $team->getLeader()) {
            return $this->redirectToRoute('app_team');
        }

        $team->setLeader($member);
        $em->flush();

        return $this->redirectToRoute('app_team', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/team/members/{id}/remove', name: 'app_team_remove_member', methods: ['POST'])]
    public function removeMember(
        int $id,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $team = $this->requireTeamLeader();

        if (!$this->isCsrfTokenValid(
            'team_remove_member_'.$id,
            $request->request->getString('_token'),
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $member = $em->getRepository(TeamMember::class)->find($id);

        if ($member === null || $member->getTeam() !== $team) {
            throw $this->createNotFoundException('Team member not found.');
        }

        // A team must retain its leader; leadership must be handed off first.
        if ($member === $team->getLeader()) {
            throw $this->createAccessDeniedException(
                'Transfer leadership before leaving the team.'
            );
        }

        // Membership requires a team, so delete the membership rather than
        // saving it with a null team. The account and application stay intact.
        $team->removeMember($member);
        $em->remove($member);
        $em->flush();

        return $this->redirectToRoute('app_team', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/team/invite-link/reset', name: 'app_team_reset_link', methods: ['POST'])]
    public function resetInviteLink(
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $team = $this->requireTeamLeader();

        if (!$this->isCsrfTokenValid(
            'team_reset_link_'.$team->getId(),
            $request->request->getString('_token'),
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        // Sixteen random bytes produce 32 hexadecimal characters,
        // matching the existing invite-code column.
        $team->setInviteCode(bin2hex(random_bytes(16)));
        $em->flush();

        return $this->redirectToRoute('app_team', [], Response::HTTP_SEE_OTHER);
    }


    #[Route('/team/invites/{id}/cancel', name: 'app_team_invite_cancel', methods: ['POST'])]
        public function cancelInvite(
            int $id,
            Request $request,
            EntityManagerInterface $em,
        ): Response {
            $team = $this->requireTeamLeader();

            if (!$this->isCsrfTokenValid(
                'team_invite_cancel_'.$id,
                $request->request->getString('_token'),
            )) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }

            $invite = $em->getRepository(TeamInvite::class)->find($id);

            // Check ownership on the server because a request can target any invite ID.
            if ($invite === null || $invite->getTeam() !== $team) {
                throw $this->createNotFoundException('Invitation not found.');
            }

            if ($invite->getStatus() !== InviteStatus::Pending) {
                return $this->redirectToRoute(
                    'app_team_invites',
                    [],
                    Response::HTTP_SEE_OTHER,
                );
            }

            $invite->setStatus(InviteStatus::Cancelled);
            $invite->setRespondedAt(new \DateTimeImmutable());
            $em->flush();

            return $this->redirectToRoute(
                'app_team_invites',
                [],
                Response::HTTP_SEE_OTHER,
            );
    }

    #[Route('/team/invites/{id}/decline', name: 'app_team_invite_decline', methods: ['POST'])]
    public function declineInvite(
        int $id,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $application = $this->me->application();
        $hackathon = $this->currentHackathon->get();

        if ($application === null || $hackathon === null) {
            throw $this->createAccessDeniedException(
                'An application for the current hackathon is required.'
            );
        }

        if (!$this->isCsrfTokenValid(
            'team_invite_decline_'.$id,
            $request->request->getString('_token'),
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $invite = $em->getRepository(TeamInvite::class)->find($id);

        // Only the recipient may respond, and only for the current hackathon.
        if (
            $invite === null
            || $invite->getInvitee() !== $application
            || $invite->getTeam()?->getHackathon() !== $hackathon
        ) {
            throw $this->createNotFoundException('Invitation not found.');
        }

        if ($invite->getStatus() !== InviteStatus::Pending) {
            return $this->redirectToRoute(
                'app_team_invites',
                [],
                Response::HTTP_SEE_OTHER,
            );
        }

        $invite->setStatus(InviteStatus::Declined);
        $invite->setRespondedAt(new \DateTimeImmutable());
        $em->flush();

        return $this->redirectToRoute(
            'app_team_invites',
            [],
            Response::HTTP_SEE_OTHER,
        );
    }
}
