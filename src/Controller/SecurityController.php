<?php

namespace App\Controller;

use App\Entity\Employee;
use App\Entity\Superior;
use App\Form\LoginType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'app_login')]
    public function index(): Response
    {
        return $this->render('security/index.html.twig');
    }

    #[Route('/connexion/employe', name: 'app_login_employee')]
    public function employeeLogin(Request $request, EntityManagerInterface $entityManager, AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        $superiors = $entityManager->getRepository(Superior::class)->findAll();
        $professions = $entityManager->getRepository(Employee::class)->createQueryBuilder('e')
            ->select('DISTINCT e.profession')
            ->getQuery()
            ->getResult();

        $professionChoices = [];
        foreach ($professions as $profession) {
            $professionChoices[$profession['profession']] = $profession['profession'];
        }

        return $this->render('security/employee_login.html.twig', [
            'error' => $error,
            'last_username' => $lastUsername,
            'superiors' => $superiors,
            'professions' => $professionChoices,
        ]);
    }

    #[Route('/connexion/superieur', name: 'app_login_superior')]
    public function superiorLogin(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/superior_login.html.twig', [
            'error' => $error,
            'last_username' => $lastUsername,
        ]);
    }

    #[Route('/employee/dashboard', name: 'app_employee_dashboard')]
    public function employeeDashboard(): Response
    {
        return $this->render('dashboard/employee.html.twig');
    }

    #[Route('/superior/dashboard', name: 'app_superior_dashboard')]
    public function superiorDashboard(): Response
    {
        return $this->render('dashboard/superior.html.twig');
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
