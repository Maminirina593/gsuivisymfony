<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangePasswordType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\ORM\EntityManagerInterface;

class ProfileController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Handle profile updates (email and profile picture) via AJAX
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/profile/update', name: 'profile_update', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function updateProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        if (!$user) {
            return new JsonResponse(['success' => false, 'message' => 'Utilisateur non connecté.'], 401);
        }

        // Retrieve form data
        $email = $request->request->get('email');
        $file = $request->files->get('profile_picture');

        // Validate email
        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Check if email is already in use by another user
            $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($existingUser && $existingUser->getId() !== $user->getId()) {
                return new JsonResponse(['success' => false, 'message' => 'Cet email est déjà utilisé.'], 400);
            }
            $user->setEmail($email);
        } elseif ($email) {
            return new JsonResponse(['success' => false, 'message' => 'Email invalide.'], 400);
        }

        // Handle profile picture upload
        $profilePictureUrl = $user->getProfileImage();
        if ($file instanceof UploadedFile) {
            // Validate file type and size
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
                return new JsonResponse(['success' => false, 'message' => 'Seuls les fichiers JPEG, PNG ou GIF sont autorisés.'], 400);
            }
            if ($file->getSize() > 2 * 1024 * 1024) { // Limit to 2MB
                return new JsonResponse(['success' => false, 'message' => 'Le fichier ne doit pas dépasser 2MB.'], 400);
            }

            // Generate unique filename
            $fileName = md5(uniqid()) . '.' . $file->guessExtension();
            $file->move(
                $this->getParameter('profiles_directory'),
                $fileName
            );

            // Delete old profile picture if it exists
            if ($user->getProfileImage()) {
                $oldFilePath = $this->getParameter('profiles_directory') . '/' . $user->getProfileImage();
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $user->setProfileImage($fileName);
            $profilePictureUrl = '/uploads/profiles/' . $fileName; // Adjust path as needed
        }

        // Persist changes
        $this->entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'email' => $user->getEmail(),
            'profilePicture' => $profilePictureUrl,
            'message' => 'Profil mis à jour avec succès.'
        ], 200);
    }

    /**
     * Handle password change
     * @param Request $request
     * @param UserPasswordHasherInterface $passwordHasher
     * @return Response
     */
    #[Route('/profile/change-password', name: 'change_password', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function changePassword(Request $request, UserPasswordHasherInterface $passwordHasher): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        if (!$user) {
            $this->addFlash('error', 'Utilisateur non connecté.');
            return $this->redirectToRoute('app_login');
        }

        if ($request->isXmlHttpRequest()) {
            // Handle AJAX request for password change
            $currentPassword = $request->request->get('current_password');
            $newPassword = $request->request->get('new_password');
            $confirmPassword = $request->request->get('confirm_password');

            // Validate inputs
            if (!$currentPassword || !$newPassword || !$confirmPassword) {
                return new JsonResponse(['success' => false, 'message' => 'Tous les champs sont requis.'], 400);
            }

            if ($newPassword !== $confirmPassword) {
                return new JsonResponse(['success' => false, 'message' => 'Les nouveaux mots de passe ne correspondent pas.'], 400);
            }

            // Verify current password
            if (!$passwordHasher->isPasswordValid($user, $currentPassword)) {
                return new JsonResponse(['success' => false, 'message' => 'Mot de passe actuel incorrect.'], 400);
            }

            // Update password
            $user->setPassword($passwordHasher->hashPassword($user, $newPassword));
            $this->entityManager->flush();

            return new JsonResponse(['success' => true, 'message' => 'Mot de passe changé avec succès.'], 200);
        }

        // Handle non-AJAX request (fallback for form rendering)
        $form = $this->createForm(ChangePasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            if ($passwordHasher->isPasswordValid($user, $data['oldPassword'])) {
                $user->setPassword($passwordHasher->hashPassword($user, $data['newPassword']));
                $this->entityManager->flush();
                $this->addFlash('success', 'Mot de passe changé avec succès.');
                return $this->redirectToRoute('home');
            } else {
                $this->addFlash('error', 'Ancien mot de passe incorrect.');
            }
        }

        return $this->render('profile/change_password.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}