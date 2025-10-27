<?php
// src/Controller/ComplexiteController.php

namespace App\Controller;

use App\Entity\Complexite;
use App\Form\ComplexiteType;
use App\Repository\ComplexiteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class ComplexiteController extends AbstractController
{
    // Affichage de la liste des complexités avec pagination
    #[Route('/complexite/{page<\d+>}', name: 'complexite_list')]
    public function index(ComplexiteRepository $complexiteRepository, PaginatorInterface $paginator, Request $request, int $page = 1): Response
    {
        // Récupérer les complexités paginées
        $complexites = $paginator->paginate(
            $complexiteRepository->findAllQuery(),
            $page, // Numéro de la page actuelle
            6 // Nombre d'éléments par page
        );

        return $this->render('complexite/ListeComplexite.html.twig', [
            'complexites' => $complexites,
        ]);
    }

    // Ajout d'une nouvelle complexité
    #[Route('/add', name: 'complexite_add', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $complexite = new Complexite();
        $form = $this->createForm(ComplexiteType::class, $complexite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer la nouvelle complexité
            $entityManager->persist($complexite);
            $entityManager->flush();

            $this->addFlash('success', 'Complexité ajoutée avec succès.');

            return $this->redirectToRoute('complexite_list');
        }

        return $this->render('complexite/AjoutComplexite.html.twig', [
            'form' => $form->createView(), // On passe le formulaire à la vue
        ]);
    }

    // Suppression d'une complexité
    #[Route('/delete/{id}', name: 'complexite_delete', methods: ['POST'])]
    public function delete(Complexite $complexite, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($complexite);
        $entityManager->flush();

        $this->addFlash('success', 'Complexité supprimée avec succès.');

        return $this->redirectToRoute('complexite_list');
    }

    // Affichage d'une complexité spécifique
    #[Route('/view/{id}', name: 'complexite_view')]
    public function view(Complexite $complexite): Response
    {
        return $this->render('complexite/VoirComplexite.html.twig', [
            'complexite' => $complexite,
        ]);
    }

    // Modification d'une complexité
    #[Route('/edit/{id}', name: 'complexite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Complexite $complexite, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ComplexiteType::class, $complexite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder les modifications
            $entityManager->flush();

            $this->addFlash('success', 'Complexité modifiée avec succès.');

            return $this->redirectToRoute('complexite_list');
        }

        return $this->render('complexite/ModifierComplexite.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
