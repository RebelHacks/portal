<?php

namespace App\Command;

use App\Entity\AuditLog;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

// Makes the account only. The welcome email is app:send-email-acceptance --judge.
#[AsCommand(name: 'app:add-judge', description: 'Makes a judge account for an email that has none')]
class AddJudgeCommand extends Command
{
    public function __construct(
        private UserRepository $users,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'The judge\'s email');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = mb_strtolower(trim($input->getArgument('email')));

        $user = $this->users->findOneBy(['email' => $email]);
        if ($user && \in_array('ROLE_JUDGE', $user->getRoles(), true)) {
            $io->success(sprintf('%s is already a judge.', $email));

            return Command::SUCCESS;
        }
        // Don't quietly turn a hacker or an organizer into a judge.
        if ($user) {
            $io->error(sprintf('%s already has an account that isn\'t a judge\'s.', $email));

            return Command::FAILURE;
        }

        $notBlank = fn (?string $name) => trim((string) $name) !== '' ? trim($name) : throw new \RuntimeException('Please enter a name.');
        $judge = (new User())
            ->setEmail($email)
            ->setFirstName($io->ask('First name', null, $notBlank))
            ->setLastName($io->ask('Last name', null, $notBlank))
            ->setRoles(['ROLE_JUDGE'])
            ->setIsVerified(true)
            ->setIsNewsletterSubscriber(false);
        // Nobody knows this password. The judge sets their own with "Forgot your password?".
        $judge->setPassword($this->hasher->hashPassword($judge, bin2hex(random_bytes(32))));
        $this->em->persist($judge);
        $this->em->flush();

        // No actor: it was run on the server.
        $this->em->persist((new AuditLog())->setAction('judge.add')->setSubjectType('user')->setSubjectId($judge->getId()));
        $this->em->flush();

        $io->success(sprintf('Made a judge account for %s. Nothing was emailed to them.', $email));

        return Command::SUCCESS;
    }
}
