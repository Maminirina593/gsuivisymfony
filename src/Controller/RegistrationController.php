<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\UserRepository;

class RegistrationController extends AbstractController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $em
    ): Response {
        // ✅ Rediriger l'utilisateur connecté vers un dashboard (pas vers login)
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard'); // change ici vers ta vraie route post-login
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user, [
            'is_first_user' => $this->isFirstUser()
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hashage du mot de passe
            $user->setPassword(
                $passwordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );

            // Premier utilisateur = Admin
            if ($this->isFirstUser()) {
                $user->addRole(User::ROLE_ADMIN);
                $this->addFlash('success', 'Compte admin créé avec succès !');
            }

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Inscription réussie !');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
            'is_first_user' => $this->isFirstUser()
        ]);
    }

    private function isFirstUser(): bool
    {
        return $this->userRepository->count([]) === 0;
    }
}
