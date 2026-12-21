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

// The only way to make an organizer: nothing in the portal's pages can give that role.
#[AsCommand(name: 'app:add-organizer', description: 'Makes an account an organizer, creating the account first if the email has none')]
class AddOrganizerCommand extends Command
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
        $this->addArgument('email', InputArgument::REQUIRED, 'The organizer\'s email');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = mb_strtolower(trim($input->getArgument('email')));

        $user = $this->users->findOneBy(['email' => $email]);
        if ($user && \in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $io->success(sprintf('%s is already an organizer.', $email));

            return Command::SUCCESS;
        }

        if ($user) {
            // getRoles() adds ROLE_USER, which isn't stored
            $user->setRoles(array_values(array_diff([...$user->getRoles(), 'ROLE_ADMIN'], ['ROLE_USER'])));
            $message = sprintf('%s is now an organizer. Their password is unchanged.', $email);
        } else {
            $notBlank = fn (?string $name) => trim((string) $name) !== '' ? trim($name) : throw new \RuntimeException('Please enter a name.');
            $user = (new User())
                ->setEmail($email)
                ->setFirstName($io->ask('First name', null, $notBlank))
                ->setLastName($io->ask('Last name', null, $notBlank))
                ->setRoles(['ROLE_ADMIN'])
                ->setIsVerified(true)
                ->setIsNewsletterSubscriber(false);
            // Nobody knows this password. They set their own with "Forgot your password?".
            $user->setPassword($this->hasher->hashPassword($user, bin2hex(random_bytes(32))));
            $this->em->persist($user);
            $message = sprintf('Made an organizer account for %s. They set a password with "Forgot your password?" on the login page.', $email);
        }
        $this->em->flush();

        // No actor: it was run on the server.
        $this->em->persist((new AuditLog())->setAction('organizer.add')->setSubjectType('user')->setSubjectId($user->getId()));
        $this->em->flush();

        $io->success($message);

        return Command::SUCCESS;
    }
}
