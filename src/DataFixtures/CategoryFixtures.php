<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;

class CategoryFixtures extends Fixture
{
    private array $categories = ['Musculation', 'Cardio', 'Nutrition', 'Mobilité'];

    public function __construct(private readonly SluggerInterface $slugger)
    {

    }

    public function load(ObjectManager $manager): void
    {
        foreach ($this->categories as $category) {
            $cat = new Category();
            $cat->setName($category);
            $cat->setSlug($this->slugger->slug($category));
            $manager->persist($cat);
        }
        $manager->flush();
    }
}
