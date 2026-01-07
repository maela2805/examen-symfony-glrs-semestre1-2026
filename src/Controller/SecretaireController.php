<?php

namespace App\Controller;

use App\Entity\DemandeRdv;
use App\Service\DemandeRdvServiceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SecretaireController extends AbstractController
{
    #[Route('/secretaire/rdv', name: 'secretaire_rdv_liste')]
    public function liste(EntityManagerInterface $em): Response
    {
        $rdvs = $em->getRepository(DemandeRdv::class)->findAll();

        return $this->render('secretaire/liste.html.twig', [
            'rdvs' => $rdvs
        ]);
    }

    #[Route('/secretaire/rdv/{id}/valider', name: 'rdv_valider')]
    public function valider(
        DemandeRdv $rdv,
        DemandeRdvServiceInterface $service
    ): Response {
        $service->valider($rdv);

        $this->addFlash('success', 'Le rendez-vous a été validé avec succès.');

        return $this->redirectToRoute('secretaire_rdv_liste');
    }

    #[Route('/secretaire/rdv/{id}/refuser', name: 'rdv_refuser')]
    public function refuser(
        DemandeRdv $rdv,
        DemandeRdvServiceInterface $service
    ): Response {
        $service->refuser($rdv);

        $this->addFlash('danger', 'Le rendez-vous a été refusé.');

        return $this->redirectToRoute('secretaire_rdv_liste');
    }
}
