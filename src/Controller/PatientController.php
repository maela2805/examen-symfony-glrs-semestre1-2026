<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Entity\DemandeRdv;
use App\Form\DemandeRdvType;
use App\Service\DemandeRdvServiceInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PatientController extends AbstractController
{
    #[Route('/patient/rdv/creer', name: 'patient_rdv_creer')]
    public function creer(
        Request $request,
        EntityManagerInterface $em,
        DemandeRdvServiceInterface $service
    ): Response {
        $patient = $em->getRepository(Patient::class)->find(1);

        if (!$patient) {
            return new Response('Patient introuvable', 404);
        }

        $rdv = new DemandeRdv();
        $rdv->setPatient($patient);

        $form = $this->createForm(DemandeRdvType::class, $rdv);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $service->creer($rdv);

            return $this->redirectToRoute('secretaire_rdv_liste');
        }


        return $this->render('patient/creer.html.twig', [
            'form'    => $form->createView(),
            'patient' => $patient,
        ]);
    }
}
