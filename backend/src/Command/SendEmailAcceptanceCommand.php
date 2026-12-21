<?php

namespace App\Command;

use App\Entity\Application;
use App\Enum\ApplicationStatus;
use App\Repository\ApplicationRepository;
use App\Repository\UserRepository;
use App\Service\AcceptanceEmailService;
use App\Service\CurrentHackathon;
use App\Service\JudgeWelcomeEmail;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:send-email-acceptance', description: 'Sends the acceptance email, with its Discord link, to an accepted hacker. With --judge, sends a judge their welcome email instead')]
class SendEmailAcceptanceCommand extends Command
{
    public function __construct(
        private UserRepository $users,
        private ApplicationRepository $applications,
        private CurrentHackathon $currentHackathon,
        private AcceptanceEmailService $acceptanceEmail,
        private EntityManagerInterface $em,
        private JudgeWelcomeEmail $judgeEmail,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'The hacker\'s account email');
        $this->addOption('judge', null, InputOption::VALUE_NONE, 'Send the judge welcome email to a judge\'s account instead');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = mb_strtolower(trim($input->getArgument('email')));

        if ($input->getOption('judge')) {
            return $this->sendJudgeEmail($email, $io);
        }

        $application = $this->getHackerApplication($email);
        if (!$application) {
            $io->error(sprintf('No application for %s at the current hackathon.', $email));

            return Command::FAILURE;
        }

        $application->setStatus(ApplicationStatus::Accepted);
        $this->em->persist($application);
        $this->em->flush();

        $this->acceptanceEmail->send($application);
        $io->success(sprintf('Sent the acceptance email to %s and marked their application as accepted.', $email));

        return Command::SUCCESS;
    }

    private function sendJudgeEmail(string $email, SymfonyStyle $io): int
    {
        $hackathon = $this->currentHackathon->get();
        if (!$hackathon) {
            $io->error('There is no current hackathon.');

            return Command::FAILURE;
        }

        $judge = $this->users->findOneBy(['email' => $email]);
        if (!$judge || !\in_array('ROLE_JUDGE', $judge->getRoles(), true)) {
            $io->error(sprintf('%s has no judge account. Make one first with app:add-judge.', $email));

            return Command::FAILURE;
        }

        $this->judgeEmail->send($judge, $hackathon);
        $io->success(sprintf('Sent the judge email to %s.', $email));

        return Command::SUCCESS;
    }

    private function getHackerApplication(string $email): ?Application
    {
        $user = $this->users->findOneBy(['email' => $email]);
        $hackathon = $this->currentHackathon->get();

        return $user && $hackathon ? $this->applications->findForUserAtHackathon($user, $hackathon) : null;
    }
}
