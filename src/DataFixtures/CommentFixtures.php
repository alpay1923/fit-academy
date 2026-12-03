<?php

namespace App\DataFixtures;

use App\Entity\Comment;
use App\Entity\Course;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class CommentFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $courses = $manager->getRepository(Course::class)->findAll();
        $users = $manager->getRepository(User::class)->findAll();

        $used = [];

        for ($i = 1; $i <= 20; $i++) {
            $course = $faker->randomElement($courses);
            $user = $faker->randomElement($users);
            $key = $user->getId().'-'.$course->getId();

            if (isset($used[$key])) {
                continue;
            }

            $used[$key] = true;

            $comment = new Comment()
                ->setContent($faker->paragraph())
                ->setRating($faker->numberBetween(1, 5))
                ->setIsDisabled(false)
                ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-15 days', 'now')))
                ->setCourse($course)
                ->setUser($user);

            $manager->persist($comment);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CourseFixtures::class,
            UserFixtures::class,
        ];
    }
}
