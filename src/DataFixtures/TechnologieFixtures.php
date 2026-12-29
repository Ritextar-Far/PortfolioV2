<?php

namespace App\DataFixtures;

use App\Entity\Technologie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TechnologieFixtures extends Fixture
{
    public const TECHNOLOGIES = [
        'symfony' => [
            'nom' => 'Symfony',
            'description' => 'Framework PHP utilisé pour concevoir des applications web structurées, sécurisées et maintenables.',
        ],
        'php' => [
            'nom' => 'PHP',
            'description' => 'Langage serveur utilisé pour développer la logique métier et les fonctionnalités des applications web.',
        ],
        'javascript' => [
            'nom' => 'JavaScript',
            'description' => 'Langage utilisé pour ajouter des interactions et améliorer le comportement dynamique des pages web.',
        ],
        'html' => [
            'nom' => 'HTML',
            'description' => 'Langage de structuration utilisé pour organiser le contenu et la sémantique des pages web.',
        ],
        'css' => [
            'nom' => 'CSS',
            'description' => 'Langage utilisé pour mettre en forme les interfaces web et gérer leur adaptation responsive.',
        ],
        'tailwind' => [
            'nom' => 'Tailwind CSS',
            'description' => 'Framework CSS utilitaire permettant de créer rapidement des interfaces web modernes et responsives.',
        ],
        'mysql' => [
            'nom' => 'MySQL',
            'description' => 'Système de gestion de bases de données relationnelles utilisé pour stocker et consulter les données.',
        ],
        'bootstrap' => [
            'nom' => 'Bootstrap',
            'description' => 'Bibliothèque CSS utilisée pour créer rapidement des interfaces responsive et cohérentes.',
        ],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::TECHNOLOGIES as $reference => $data) {
            $technologie = $manager->getRepository(Technologie::class)->findOneBy(['Nom' => $data['nom']]);

            if (!$technologie instanceof Technologie) {
                $technologie = new Technologie();
                $technologie->setNom($data['nom']);
                $manager->persist($technologie);
            }

            $technologie->setDescription($data['description']);
            $this->addReference('technologie-' . $reference, $technologie);
        }

        $manager->flush();
    }
}
