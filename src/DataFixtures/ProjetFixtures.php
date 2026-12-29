<?php

namespace App\DataFixtures;

use App\Entity\Projet;
use App\Entity\Technologie;
use App\DataFixtures\TechnologieFixtures;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProjetFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $technologies = [];

        foreach (TechnologieFixtures::TECHNOLOGIES as $reference => $data) {
            $technologie = $manager->getRepository(Technologie::class)->findOneBy(['Nom' => $data['nom']]);

            if (!$technologie instanceof Technologie) {
                $technologie = new Technologie();
                $technologie->setNom($data['nom']);
                $manager->persist($technologie);
            }

            $technologie->setDescription($data['description']);
            $technologies[$reference] = $technologie;
        }

        $projets = [
            [
                'titre' => 'Portfolio personnel',
                'description' => 'Création de mon portfolio avec présentation de mon parcours, mes compétences et mes projets.',
                'image' => 'images/projets/portfolio.png',
                'lien' => 'https://github.com/Ritextar-Far/Portfolio',
                'type' => true,
                'technologies' => ['symfony', 'php', 'javascript', 'html', 'css'],
            ],
            [
                'titre' => 'Application de gestion',
                'description' => 'Application web permettant de gérer des données et d’administrer facilement les informations associées.',
                'image' => 'images/projets/application.png',
                'lien' => 'https://github.com/Ritextar-Far',
                'type' => false,
                'technologies' => ['symfony', 'php', 'mysql', 'bootstrap'],
            ],
            [
                'titre' => 'Site vitrine responsive',
                'description' => 'Site vitrine moderne, responsive et adapté aux ordinateurs, tablettes et téléphones.',
                'image' => 'images/projets/site-vitrine.png',
                'lien' => 'https://github.com/Ritextar-Far',
                'type' => true,
                'technologies' => ['html', 'css', 'javascript', 'bootstrap'],
            ],
        ];

        foreach ($projets as $data) {
            $projet = new Projet();
            $projet->setTitre($data['titre']);
            $projet->setDescription($data['description']);
            $projet->setImage($data['image']);
            $projet->setLien($data['lien']);
            $projet->setType($data['type']);

            foreach ($data['technologies'] as $reference) {
                $projet->addTechnologie($technologies[$reference]);
            }

            $manager->persist($projet);
        }

        $manager->flush();
    }
}
