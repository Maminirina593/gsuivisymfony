<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\UserRoleType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;  // Importation de l'EntityManager

class UtilisateurController extends AbstractController
{
    private $entityManager;

    // Injection de EntityManagerInterface dans le constructeur
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/Utilisateur/list', name: 'utilisateur_list')]
    public function list(UserRepository $userRepository)
    {
        // Appelle la méthode pour récupérer tous les utilisateurs triés par ID décroissant
        $users = $userRepository->findAllOrderByIdDesc();

        // Affiche la vue en passant les utilisateurs récupérés
        return $this->render('Utilisateur/ListeUtilisateur.html.twig', [
            'users' => $users,
        ]);
    }

    /**
     * @Route("/Utilisateur/{id}/modifier-roles", name="utilisateur_modifier_roles")
     */
    public function modifyRoles($id, Request $request, UserRepository $userRepository)
    {
        // Vérifie si l'utilisateur connecté est un administrateur
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        // Récupère l'utilisateur à modifier
        $user = $userRepository->find($id);

        // Si l'utilisateur n'existe pas, redirige
        if (!$user) {
            throw $this->createNotFoundException('Utilisateur non trouvé');
        }

        // Crée le formulaire avec les rôles actuels de l'utilisateur
        $form = $this->createForm(UserRoleType::class, $user);

        // Gère la soumission du formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarde les changements dans la base de données
            $this->entityManager->flush();  // Utilisation de l'entity manager injecté

            // Affiche un message de succès
            $this->addFlash('success', 'Les rôles ont été modifiés avec succès.');

            return $this->redirectToRoute('utilisateur_list');  // Redirige vers la liste des utilisateurs
        }

        // Affiche le formulaire dans la vue
        return $this->render('Utilisateur/ModifierRoles.html.twig', [
            'form' => $form->createView(),
            'user' => $user,
        ]);
    }
}
