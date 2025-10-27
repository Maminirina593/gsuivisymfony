<?php

namespace App\Controller;

use App\Entity\Statut;
use App\Form\StatutType;
use App\Repository\StatutRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class StatutController extends AbstractController
{
    // Affichage de la liste des statuts avec recherche, pagination et tri par ID
    #[Route('/statut/Liste', name: 'statut_list')]
    public function index(StatutRepository $statutRepository, PaginatorInterface $paginator, Request $request): Response
    {
        // Récupérer le numéro de page depuis la query string, par défaut à 1
        $page = $request->query->getInt('page', 1);

        // Récupérer la valeur du champ de recherche depuis la requête (GET)
        $search = $request->query->get('search', '');

        // Récupérer les statuts paginés avec recherche
        $query = $statutRepository->findAllQueryWithSearch($search);

        // Tri par ID décroissant
        $query->orderBy('s.id', 'DESC');

        // Paginer les résultats
        $statuts = $paginator->paginate(
            $query,      // Query à paginer
            $page,      // Numéro de la page actuelle
            7           // Nombre d'éléments par page
        );

        return $this->render('statut/ListeStatut.html.twig', [
            'statuts' => $statuts,
            'search' => $search, // Passer le terme de recherche à la vue
        ]);
    }

    // Ajout d'un nouveau statut
    #[Route('/statut/Ajout', name: 'statut_ajout', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $statut = new Statut();
        $form = $this->createForm(StatutType::class, $statut);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer le nouveau statut
            $entityManager->persist($statut);
            $entityManager->flush();

            $this->addFlash('success', 'Statut ajouté avec succès.');

            return $this->redirectToRoute('statut_list');
        }

        return $this->render('statut/AjoutStatut.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Suppression d'un statut
    #[Route('/statut/Supprimer/{id}', name: 'statut_delete', methods: ['POST'])]
    public function delete(Statut $statut, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($statut);
        $entityManager->flush();

        $this->addFlash('success', 'Statut supprimé avec succès.');

        return $this->redirectToRoute('statut_list');
    }

    // Affichage d'un statut spécifique
    #[Route('/statut/Voir/{id}', name: 'statut_view')]
    public function view(Statut $statut): Response
    {
        return $this->render('statut/VoirStatut.html.twig', [
            'statut' => $statut,
        ]);
    }

    // Modification d'un statut
    #[Route('/statut/Modifier/{id}', name: 'statut_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Statut $statut, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StatutType::class, $statut);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder les modifications
            $entityManager->flush();

            $this->addFlash('success', 'Statut modifié avec succès.');

            return $this->redirectToRoute('statut_list');
        }

        return $this->render('statut/ModifierStatut.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}