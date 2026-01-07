<?php

namespace App\Service;

use App\Entity\DemandeRdv;

interface DemandeRdvServiceInterface
{
    public function creer(DemandeRdv $rdv): void;
    public function valider(DemandeRdv $rdv): void;
    public function refuser(DemandeRdv $rdv): void;
}
