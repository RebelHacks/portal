<?php

namespace App\Command;

use App\Entity\Application;
use App\Entity\AuditLog;
use App\Entity\User;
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
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:send-email-acceptance', description: 'Sends the acceptance email, with its Discord link, to an accepted hacker. With --judge, sends the judge email instead')]
class SendEmailAcceptanceCommand extends Command
{
    public function __construct(
        private UserRepository $users,
        private ApplicationRepository $applications,
        private CurrentHackathon $currentHackathon,
        private AcceptanceEmailService $acceptanceEmail,
        private EntityManagerInterface $em,
        private JudgeWelcomeEmail $judgeEmail,
        private UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'The hacker\'s account email');
        $this->addOption('judge', null, InputOption::VALUE_NONE, 'Send the judge email, making the judge an account first if they have none');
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
        // Don't quietly turn a hacker or an organizer into a judge.
        if ($judge && !\in_array('ROLE_JUDGE', $judge->getRoles(), true)) {
            $io->error(sprintf('%s already has an account that isn\'t a judge\'s.', $email));

            return Command::FAILURE;
        }

        if (!$judge) {
            $notBlank = fn (?string $name) => trim((string) $name) !== '' ? trim($name) : throw new \RuntimeException('Please enter a name.');
            $judge = (new User())
                ->setEmail($email)
                ->setFirstName($io->ask('First name', null, $notBlank))
                ->setLastName($io->ask('Last name', null, $notBlank))
                ->setRoles(['ROLE_JUDGE'])
                ->setIsVerified(true)
                ->setIsNewsletterSubscriber(false);
            // Nobody knows this password. The judge sets their own from the email.
            $judge->setPassword($this->hasher->hashPassword($judge, bin2hex(random_bytes(32))));
            $this->em->persist($judge);
            $this->em->flush();

            // No actor: it was run on the server.
            $this->em->persist((new AuditLog())->setAction('judge.add')->setSubjectType('user')->setSubjectId($judge->getId()));
            $this->em->flush();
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
