<?php

namespace App\Controller;

use App\Entity\Employee;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/superior')]
#[IsGranted('ROLE_SUPERIOR')]
class SuperiorEmployeeController extends AbstractController
{
    #[Route('/employees', name: 'app_superior_employees')]
    public function employees(EntityManagerInterface $entityManager): Response
    {
        $employees = $entityManager->getRepository(Employee::class)->findAll();
        
        return $this->render('superior/employees.html.twig', [
            'employees' => $employees,
        ]);
    }

    #[Route('/subordinates', name: 'app_superior_subordinates')]
    public function subordinates(EntityManagerInterface $entityManager): Response
    {
        $superior = $this->getUser();
        $subordinates = $superior->getEmployees();
        
        return $this->render('superior/subordinates.html.twig', [
            'subordinates' => $subordinates,
        ]);
    }

    #[Route('/profile', name: 'app_superior_profile')]
    public function profile(): Response
    {
        $superior = $this->getUser();
        
        return $this->render('superior/profile.html.twig', [
            'superior' => $superior,
        ]);
    }
}
