<?php

namespace App\Entity;

use App\Enum\TypePrestation;
use App\Enum\Specialite;
use App\Enum\StatutDemande;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class DemandeRdv
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Patient $patient;

    #[ORM\Column(enumType: TypePrestation::class)]
    private TypePrestation $typePrestation;

    #[ORM\Column(enumType: Specialite::class)]
    private Specialite $specialite;

    #[ORM\Column]
    private \DateTimeImmutable $dateRdv;

    #[ORM\Column(enumType: StatutDemande::class)]
    private StatutDemande $statut;

    public function __construct()
    {
        $this->statut = StatutDemande::EN_ATTENTE;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPatient(): Patient
    {
        return $this->patient;
    }

    public function getTypePrestation(): TypePrestation
    {
        return $this->typePrestation;
    }

    public function getSpecialite(): Specialite
    {
        return $this->specialite;
    }

    public function getDateRdv(): \DateTimeImmutable
    {
        return $this->dateRdv;
    }

    public function getStatut(): StatutDemande
    {
        return $this->statut;
    }

    public function setPatient(Patient $patient): self
    {
        $this->patient = $patient;
        return $this;
    }

    public function setTypePrestation(TypePrestation $typePrestation): self
    {
        $this->typePrestation = $typePrestation;
        return $this;
    }

    public function setSpecialite(Specialite $specialite): self
    {
        $this->specialite = $specialite;
        return $this;
    }

    public function setDateRdv(\DateTimeImmutable $dateRdv): self
    {
        $this->dateRdv = $dateRdv;
        return $this;
    }

    public function setStatut(StatutDemande $statut): self
    {
        $this->statut = $statut;
        return $this;
    }
}
