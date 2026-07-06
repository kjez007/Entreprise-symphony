<?php

namespace App\Security;

use App\Entity\Employee;
use App\Entity\Superior;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class LoginFormAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE_EMPLOYEE = 'app_login_employee';
    public const LOGIN_ROUTE_SUPERIOR = 'app_login_superior';

    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function authenticate(Request $request): Passport
    {
        $email = $request->request->get('email', '');
        $password = $request->request->get('password', '');

        // Déterminer si c'est une connexion employé ou supérieur
        $isEmployeeLogin = str_contains($request->getPathInfo(), 'employe');

        if ($isEmployeeLogin) {
            $superiorId = $request->request->get('superior');
            $profession = $request->request->get('profession');

            $userBadge = new UserBadge($email, function ($userIdentifier) use ($superiorId, $profession) {
                $user = $this->entityManager->getRepository(Employee::class)->findOneBy(['email' => $userIdentifier]);
                
                if (!$user) {
                    throw new \Exception('Email non trouvé.');
                }

                // Vérifier que l'employé a bien ce supérieur
                $hasSuperior = false;
                foreach ($user->getSuperiors() as $empSuperior) {
                    if ($empSuperior->getId() == $superiorId) {
                        $hasSuperior = true;
                        break;
                    }
                }

                if (!$hasSuperior) {
                    throw new \Exception('Ce supérieur n\'est pas associé à votre compte.');
                }

                if ($user->getProfession() !== $profession) {
                    throw new \Exception('La profession ne correspond pas.');
                }

                return $user;
            });
        } else {
            $userBadge = new UserBadge($email, function ($userIdentifier) {
                $user = $this->entityManager->getRepository(Superior::class)->findOneBy(['email' => $userIdentifier]);
                
                if (!$user) {
                    throw new \Exception('Email non trouvé.');
                }

                return $user;
            });
        }

        return new SelfValidatingPassport($userBadge);
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        $user = $token->getUser();
        
        if ($user instanceof Employee) {
            return new RedirectResponse($this->urlGenerator->generate('app_employee_dashboard'));
        } elseif ($user instanceof Superior) {
            return new RedirectResponse($this->urlGenerator->generate('app_superior_dashboard'));
        }

        return new RedirectResponse($this->urlGenerator->generate('app_home'));
    }

    protected function getLoginUrl(Request $request): string
    {
        if (str_contains($request->getPathInfo(), 'employe')) {
            return $this->urlGenerator->generate(self::LOGIN_ROUTE_EMPLOYEE);
        }
        
        return $this->urlGenerator->generate(self::LOGIN_ROUTE_SUPERIOR);
    }
}
