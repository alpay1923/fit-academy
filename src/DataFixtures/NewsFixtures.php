<?php

namespace App\DataFixtures;

use App\Entity\News;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\String\Slugger\SluggerInterface;

class NewsFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly SluggerInterface $slugger)
    {

    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $users = $manager->getRepository(User::class)->findAll();

        for ($i = 1; $i <= 8; $i++) {
            $news = new News()
                ->setName($faker->words(rand(2, 5), true))
                ->setContent($faker->paragraphs(rand(2, 4), true))
                ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-20 days', 'now')))
                ->setUpdatedAt(new \DateTimeImmutable())
                ->setImage($i.'.jpg')
                ->setUser($users[array_rand($users)]);
            $news->setSlug($this->slugger->slug($news->getName()));
            $manager->persist($news);
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
