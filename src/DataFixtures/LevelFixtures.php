<?php

namespace App\DataFixtures;

use App\Entity\Level;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LevelFixtures extends Fixture
{
    private array $levels = [
        'Débutant' => 'Aucune connaissance n\'est nécessaire.',
        'Intermédiaire' => 'Avoir déjà pratiqué quelques mois.',
        'Avancé' => 'Bonne condition physique et expérience requises.',
    ];

    public function load(ObjectManager $manager): void
    {
        foreach ($this->levels as $name => $prerequisite) {
            $level = new Level();
            $level->setName($name);
            $level->setPrerequisite($prerequisite);
            $manager->persist($level);
        }
        $manager->flush();
    }
}
