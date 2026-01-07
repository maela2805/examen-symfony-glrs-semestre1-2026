<?php

namespace App\Service;

use App\Entity\DemandeRdv;
use App\Enum\StatutDemande;
use Doctrine\ORM\EntityManagerInterface;

class DemandeRdvService implements DemandeRdvServiceInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function creer(DemandeRdv $rdv): void
    {
        $this->em->persist($rdv);
        $this->em->flush();
    }

    public function valider(DemandeRdv $rdv): void
    {
        $rdv->setStatut(StatutDemande::VALIDEE);
        $this->em->flush();
    }

    public function refuser(DemandeRdv $rdv): void
    {
        $rdv->setStatut(StatutDemande::REFUSEE);
        $this->em->flush();
    }
}
