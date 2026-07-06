<?php

namespace App\Controller;

use App\Entity\Demande;
use App\Form\DemandeResponseType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/superior')]
#[IsGranted('ROLE_SUPERIOR')]
class SuperiorController extends AbstractController
{
    #[Route('/demandes', name: 'app_superior_demandes')]
    public function demandes(EntityManagerInterface $entityManager): Response
    {
        $superior = $this->getUser();
        $demandes = $entityManager->getRepository(Demande::class)->findBySuperior($superior);

        return $this->render('superior/demandes.html.twig', [
            'demandes' => $demandes,
        ]);
    }

    #[Route('/demandes-en-attente', name: 'app_superior_demandes_en_attente')]
    public function demandesEnAttente(EntityManagerInterface $entityManager): Response
    {
        $superior = $this->getUser();
        $demandes = $entityManager->getRepository(Demande::class)->findEnAttenteBySuperior($superior);

        return $this->render('superior/demandes_en_attente.html.twig', [
            'demandes' => $demandes,
        ]);
    }

    #[Route('/demande/{id}/repondre', name: 'app_superior_repondre_demande')]
    public function repondreDemande(Demande $demande, Request $request, EntityManagerInterface $entityManager): Response
    {
        $superior = $this->getUser();
        
        // Vérifier que le supérieur est bien concerné par cette demande
        if (!$demande->getSuperiors()->contains($superior)) {
            $this->addFlash('error', 'Vous n\'êtes pas autorisé à répondre à cette demande.');
            return $this->redirectToRoute('app_superior_demandes_en_attente');
        }

        $form = $this->createForm(DemandeResponseType::class, $demande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $demande->setDateReponse(new \DateTime());
            $entityManager->flush();

            $this->addFlash('success', 'Votre réponse a été enregistrée avec succès.');
            return $this->redirectToRoute('app_superior_demandes_en_attente');
        }

        return $this->render('superior/repondre_demande.html.twig', [
            'form' => $form->createView(),
            'demande' => $demande,
        ]);
    }

    #[Route('/demande/{id}/approuver', name: 'app_superior_approuver_demande')]
    public function approuverDemande(Demande $demande, EntityManagerInterface $entityManager): Response
    {
        $superior = $this->getUser();
        
        if (!$demande->getSuperiors()->contains($superior)) {
            $this->addFlash('error', 'Vous n\'êtes pas autorisé à approuver cette demande.');
            return $this->redirectToRoute('app_superior_demandes_en_attente');
        }

        $demande->setStatut(Demande::STATUT_APPROUVE);
        $demande->setDateReponse(new \DateTime());
        $demande->setReponseSuperieur('Demande approuvée');
        $entityManager->flush();

        $this->addFlash('success', 'La demande a été approuvée avec succès.');
        return $this->redirectToRoute('app_superior_demandes_en_attente');
    }

    #[Route('/demande/{id}/rejeter', name: 'app_superior_rejeter_demande')]
    public function rejeterDemande(Demande $demande, Request $request, EntityManagerInterface $entityManager): Response
    {
        $superior = $this->getUser();
        
        if (!$demande->getSuperiors()->contains($superior)) {
            $this->addFlash('error', 'Vous n\'êtes pas autorisé à rejeter cette demande.');
            return $this->redirectToRoute('app_superior_demandes_en_attente');
        }

        if ($request->isMethod('POST')) {
            $motif = $request->request->get('motif');
            if (empty($motif)) {
                $this->addFlash('error', 'Veuillez fournir un motif de rejet.');
                return $this->redirectToRoute('app_superior_rejeter_demande', ['id' => $demande->getId()]);
            }

            $demande->setStatut(Demande::STATUT_REJETE);
            $demande->setDateReponse(new \DateTime());
            $demande->setReponseSuperieur($motif);
            $entityManager->flush();

            $this->addFlash('success', 'La demande a été rejetée avec succès.');
            return $this->redirectToRoute('app_superior_demandes_en_attente');
        }

        return $this->render('superior/rejeter_demande.html.twig', [
            'demande' => $demande,
        ]);
    }
}
