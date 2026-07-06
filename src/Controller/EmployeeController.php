<?php

namespace App\Controller;

use App\Entity\Demande;
use App\Form\DemandeType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/employee')]
#[IsGranted('ROLE_EMPLOYEE')]
class EmployeeController extends AbstractController
{
    #[Route('/profile', name: 'app_employee_profile')]
    public function profile(): Response
    {
        $employee = $this->getUser();
        
        return $this->render('employee/profile.html.twig', [
            'employee' => $employee,
        ]);
    }

    #[Route('/communication', name: 'app_employee_communication')]
    public function communication(Request $request, EntityManagerInterface $entityManager): Response
    {
        $employee = $this->getUser();
        $demande = new Demande();
        $form = $this->createForm(DemandeType::class, $demande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $demande->setEmployee($employee);
            $entityManager->persist($demande);
            $entityManager->flush();

            $this->addFlash('success', 'Votre demande a été envoyée avec succès !');

            return $this->redirectToRoute('app_employee_communication');
        }

        $demandes = $entityManager->getRepository(Demande::class)->findByEmployee($employee);

        return $this->render('employee/communication.html.twig', [
            'form' => $form->createView(),
            'demandes' => $demandes,
        ]);
    }

    #[Route('/demandes', name: 'app_employee_demandes')]
    public function demandes(EntityManagerInterface $entityManager): Response
    {
        $employee = $this->getUser();
        $demandes = $entityManager->getRepository(Demande::class)->findByEmployee($employee);

        return $this->render('employee/demandes.html.twig', [
            'demandes' => $demandes,
        ]);
    }
}
