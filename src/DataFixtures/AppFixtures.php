<?php

namespace App\DataFixtures;

use App\Entity\Patient;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $patients = [
            ['Diallo','Amadou','770000001','Dakar'],
            ['Fall','Moussa','770000002','Thiès'],
            ['Ndiaye','Awa','770000003','Saint-Louis'],
        ];

        foreach ($patients as $p) {
            $patient = new Patient();
            $patient->setNom($p[0])
                    ->setPrenom($p[1])
                    ->setTelephone($p[2])
                    ->setAdresse($p[3]);

            $manager->persist($patient);
        }

        $manager->flush();
    }
}
