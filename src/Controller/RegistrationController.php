<?php

namespace App\Controller;

use App\Entity\Employee;
use App\Entity\Superior;
use App\Form\EmployeeRegistrationType;
use App\Form\SuperiorRegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class RegistrationController extends AbstractController
{
    #[Route('/inscription', name: 'app_registration')]
    public function index(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        return $this->render('registration/index.html.twig');
    }

    #[Route('/inscription/employe', name: 'app_employee_registration')]
    public function employeeRegistration(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        $employee = new Employee();
        $form = $this->createForm(EmployeeRegistrationType::class, $employee);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('password')->getData();
            $hashedPassword = $passwordHasher->hashPassword($employee, $plainPassword);
            $employee->setPassword($hashedPassword);

            $entityManager->persist($employee);
            $entityManager->flush();

            $this->addFlash('success', 'Votre compte employé a été créé avec succès!');

            return $this->redirectToRoute('app_login_employee');
        }

        return $this->render('registration/employee.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/inscription/superieur', name: 'app_superior_registration')]
    public function superiorRegistration(Request $request, UserPasswordHasherInterface $passwordHasher, EntityManagerInterface $entityManager): Response
    {
        $superior = new Superior();
        $form = $this->createForm(SuperiorRegistrationType::class, $superior);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('password')->getData();
            
            // Vérifier que le mot de passe correspond au mot de passe de l'entreprise
            if ($plainPassword !== '2024@JEZ') {
                $this->addFlash('error', 'Le mot de passe entreprise est incorrect.');
                return $this->render('registration/superior.html.twig', [
                    'form' => $form->createView(),
                ]);
            }

            $hashedPassword = $passwordHasher->hashPassword($superior, $plainPassword);
            $superior->setPassword($hashedPassword);

            $entityManager->persist($superior);
            $entityManager->flush();

            $this->addFlash('success', 'Votre compte supérieur a été créé avec succès!');

            return $this->redirectToRoute('app_login_superior');
        }

        return $this->render('registration/superior.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
