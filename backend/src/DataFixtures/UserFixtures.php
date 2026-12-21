<?php

namespace App\DataFixtures;

use App\Controller\TermsController;
use App\Entity\Application;
use App\Entity\Hackathon;
use App\Entity\User;
use App\Enum\ApplicationStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

// Hackers with applications, two per test team, and thirty judges. Every password is "password".
// The three logins in the README are @demo.com. The rest are @example.com, which can never receive mail.
class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public const TEST_TEAM_COUNT = 25;
    public const JUDGE_COUNT = 30;

    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $hackathon = $this->getReference(HackathonFixtures::HACKATHON, Hackathon::class);

        // hash once: the same password for everyone, and hashing once per person takes a minute
        $hash = $this->passwordHasher->hashPassword(new User(), 'password');

        $hackers = [
            ['Ava', 'Nguyen', 'ava@demo.com', 'Computer Science'],
            ['Liam', 'Chen', 'liam@example.com', 'Computer Engineering'],
            ['Mateo', 'Rivera', 'mateo@example.com', 'Electrical Engineering'],
            ['Jordan', 'Lee', 'jordan@example.com', 'Mechanical Engineering'],
            ['Sofia', 'Patel', 'sofia@example.com', 'Computer Science'],
            ['Noah', 'Brooks', 'noah@example.com', 'Information Systems'],
            ['Eva', 'Flores', 'eva@example.com', 'Mathematics'],
            ['Alex', 'Kim', 'alex@example.com', 'Computer Science'],
        ];

        foreach ($hackers as $i => [$firstName, $lastName, $email, $major]) {
            $user = $this->user($manager, $firstName, $lastName, $email, $hash);
            $this->application($manager, $user, $hackathon, $major, $i % 2 === 0);
        }

        for ($i = 1; $i <= self::TEST_TEAM_COUNT; $i++) {
            $number = sprintf('%02d', $i);

            foreach (['lead' => 'Lead', 'member' => 'Member'] as $kind => $lastName) {
                $user = $this->user($manager, sprintf('ZZ Team %s', $number), $lastName, sprintf('zz.team.%s.%s@%s', $number, $kind, $i === 1 && $kind === 'lead' ? 'demo.com' : 'example.com'), $hash);
                $application = $this->application($manager, $user, $hackathon, 'Computer Science', $i % 3 === 0);
                $this->addReference(self::applicationReference($i, $kind), $application);
            }
        }

        for ($i = 1; $i <= self::JUDGE_COUNT; $i++) {
            $judge = $this->user($manager, 'Judge', sprintf('%02d', $i), sprintf('judge%d@%s', $i, $i === 1 ? 'demo.com' : 'example.com'), $hash);
            $judge->setRoles(['ROLE_JUDGE']);
            $this->addReference('judge_' . $i, $judge);
        }

        $manager->flush();
    }

    public static function applicationReference(int $team, string $kind): string
    {
        return sprintf('application_team_%02d_%s', $team, $kind);
    }

    public function getDependencies(): array
    {
        return [HackathonFixtures::class];
    }

    private function user(ObjectManager $manager, string $firstName, string $lastName, string $email, string $hash): User
    {
        $user = (new User())
            ->setFirstName($firstName)
            ->setLastName($lastName)
            ->setEmail($email)
            ->setPassword($hash)
            ->setIsVerified(true)
            ->setIsNewsletterSubscriber(false);
        $manager->persist($user);

        return $user;
    }

    private function application(ObjectManager $manager, User $user, Hackathon $hackathon, string $major, bool $attendedBefore): Application
    {
        $application = (new Application())
            ->setUser($user)
            ->setHackathon($hackathon)
            ->setSchool('University of Nevada, Las Vegas')
            ->setMajor($major)
            ->setAttendedBefore($attendedBefore)
            ->setAgreedToTermsAt(new \DateTimeImmutable())
            ->setTermsVersion(TermsController::VERSION)
            // sample people have a spot, the way a real sign-up under capacity does
            ->setStatus(ApplicationStatus::Accepted);
        $manager->persist($application);

        return $application;
    }
}
