<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Level;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\String\Slugger\SluggerInterface;

class CourseFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly SluggerInterface $slugger)
    {

    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $categories = $manager->getRepository(Category::class)->findAll();
        $levels = $manager->getRepository(Level::class)->findAll();
        $users = $manager->getRepository(User::class)->findAll();

        for ($i = 1; $i <= 12; $i++) {
            $prices = [29.90, 39.00, 49.90, 59.00, 69.90, 79.00, 89.90, 99.00, 119.00, 149.90];
            $course = new Course()
                ->setName($faker->words(rand(2, 4), true))
                ->setContent($faker->paragraphs(rand(3, 5), true))
                ->setPrice($faker->randomElement($prices))
                ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-30 days', 'now')))
                ->setImage($i.'.jpg')
                ->setIsPublished($faker->boolean(90))
                ->setUpdatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-10 days', 'now')))
                ->setCategory($faker->randomElement($categories))
                ->setLevel($faker->randomElement($levels))
                ->setUser($users[array_rand($users)]);
            $course->setSlug($this->slugger->slug($course->getName()));
            $manager->persist($course);
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
            LevelFixtures::class,
            UserFixtures::class,
        ];
    }
}
