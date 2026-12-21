<?php

namespace App\DataFixtures;

use App\Entity\Submission;
use App\Entity\Team;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

// A write-up for most test teams, so judges have something to read. Every fifth team has none.
class SubmissionFixtures extends Fixture implements DependentFixtureInterface
{
    private const PROJECTS = [
        ['Campus Bus Tracker', 'Shows where each campus shuttle is and when it reaches your stop.', 'React, Node.js, PostgreSQL'],
        ['Lab Seat Finder', 'Counts free seats in the computer labs with a camera at each door.', 'Python, OpenCV, Flask'],
        ['Study Group Match', 'Pairs students in the same class who are free at the same times.', 'Swift, Firebase'],
        ['Meal Swipe Share', 'Lets students give unused meal swipes to classmates who need one.', 'Kotlin, Spring Boot, MySQL'],
        ['Lecture Notes Search', 'Makes a semester of lecture recordings searchable by what was said.', 'Python, FastAPI, SQLite'],
    ];

    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= UserFixtures::TEST_TEAM_COUNT; $i++) {
            if ($i % 5 === 0) {
                continue;
            }

            [$name, $description, $tech] = self::PROJECTS[$i % count(self::PROJECTS)];
            $manager->persist((new Submission())
                ->setTeam($this->getReference(TeamFixtures::teamReference($i), Team::class))
                ->setProjectName(sprintf('%s %02d', $name, $i))
                ->setDescription($description)
                ->setTech($tech)
                ->setGithubUrl(sprintf('https://github.com/example/test-team-%02d', $i))
                ->setDevpostUrl(sprintf('https://devpost.com/software/test-team-%02d', $i)));
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [TeamFixtures::class];
    }
}
