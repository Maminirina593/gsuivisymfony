<?php

namespace App\Controller;

use App\Entity\Equipe;
use App\Form\EquipeType;
use App\Repository\EquipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class EquipeController extends AbstractController
{
    // Affichage de la liste des équipes avec recherche, pagination et tri par ID
    #[Route('/equipe/Liste', name: 'equipe_list')]
    public function index(EquipeRepository $equipeRepository, PaginatorInterface $paginator, Request $request): Response
    {
        // Récupérer le numéro de page depuis la query string, par défaut à 1
        $page = $request->query->getInt('page', 1);

        // Récupérer la valeur du champ de recherche depuis la requête
        $search = $request->query->get('search', '');

        // Récupérer les équipes paginées avec recherche
        $query = $equipeRepository->findAllQueryWithSearch($search);

        // Tri par ID décroissant
        $query->orderBy('e.id', 'DESC');

        // Paginer les résultats
        $equipes = $paginator->paginate(
            $query,      // Query à paginer
            $page,       // Numéro de la page actuelle
            7            // Nombre d'éléments par page
        );

        return $this->render('equipe/ListeEquipe.html.twig', [
            'equipes' => $equipes,
            'search' => $search, // Passer le terme de recherche à la vue
        ]);
    }

    // Ajout d'une nouvelle équipe
    #[Route('/equipe/Ajout', name: 'equipe_add', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $equipe = new Equipe();
        $form = $this->createForm(EquipeType::class, $equipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer la nouvelle équipe
            $entityManager->persist($equipe);
            $entityManager->flush();

            $this->addFlash('success', 'Équipe ajoutée avec succès.');

            return $this->redirectToRoute('equipe_list');
        }

        return $this->render('equipe/AjoutEquipe.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Suppression d'une équipe
    #[Route('/equipe/Supprimer/{id}', name: 'equipe_delete', methods: ['POST'])]
    public function delete(Equipe $equipe, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($equipe);
        $entityManager->flush();

        $this->addFlash('success', 'Équipe supprimée avec succès.');

        return $this->redirectToRoute('equipe_list');
    }

    // Affichage d'une équipe spécifique
    #[Route('/equipe/Voir/{id}', name: 'equipe_view')]
    public function view(Equipe $equipe): Response
    {
        return $this->render('equipe/VoirEquipe.html.twig', [
            'equipe' => $equipe,
        ]);
    }

    // Modification d'une équipe
    #[Route('/equipe/Modifier/{id}', name: 'equipe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Equipe $equipe, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EquipeType::class, $equipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder les modifications
            $entityManager->flush();

            $this->addFlash('success', 'Équipe modifiée avec succès.');

            return $this->redirectToRoute('equipe_list');
        }

        return $this->render('equipe/ModifierEquipe.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}