<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class CategorieController extends AbstractController
{
    // Affichage de la liste des catégories avec recherche, pagination et tri par ID
    #[Route('/categories/Liste/{page<\d+>}', name: 'categorie_list')]
    public function index(CategorieRepository $categorieRepository, PaginatorInterface $paginator, Request $request, int $page = 1): Response
    {
        // Récupérer la valeur du champ de recherche depuis la requête (GET)
        $search = $request->query->get('search', '');

        // Récupérer les catégories paginées avec recherche
        $query = $categorieRepository->findAllQueryWithSearch($search);

        // Tri par ID décroissant
        $query->orderBy('c.id', 'DESC');

        // Paginer les résultats
        $categories = $paginator->paginate(
            $query,      // Query à paginer
            $page,       // Numéro de la page actuelle
            6            // Nombre d'éléments par page
        );

        return $this->render('categorie/ListeCategorie.html.twig', [
            'categories' => $categories,
            'search' => $search, // Passer le terme de recherche à la vue
        ]);
    }

    // Ajout d'une nouvelle catégorie
    #[Route('/categories/Ajout', name: 'categorie_add', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer la nouvelle catégorie
            $entityManager->persist($categorie);
            $entityManager->flush();

            $this->addFlash('success', 'Catégorie ajoutée avec succès.');

            return $this->redirectToRoute('categorie_list');
        }

        return $this->render('categorie/AjoutCategorie.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Suppression d'une catégorie
    #[Route('/categories/Supprimer/{id}', name: 'categorie_delete', methods: ['POST'])]
    public function delete(Categorie $categorie, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($categorie);
        $entityManager->flush();

        $this->addFlash('success', 'Catégorie supprimée avec succès.');

        return $this->redirectToRoute('categorie_list');
    }

    // Affichage d'une catégorie spécifique
    #[Route('/categories/Voir/{id}', name: 'categorie_view')]
    public function view(Categorie $categorie): Response
    {
        return $this->render('categorie/VoirCategorie.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    // Modification d'une catégorie
    #[Route('/categories/Modifier/{id}', name: 'categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Categorie $categorie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder les modifications
            $entityManager->flush();

            $this->addFlash('success', 'Catégorie modifiée avec succès.');

            return $this->redirectToRoute('categorie_list');
        }

        return $this->render('categorie/ModifierCategorie.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}