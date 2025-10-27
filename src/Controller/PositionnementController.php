<?php

namespace App\Controller;

use App\Entity\Positionnement;
use App\Form\PositionnementType;
use App\Repository\PositionnementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class PositionnementController extends AbstractController
{
    // Affichage de la liste des positionnements avec pagination
    #[Route('/positionnement/{page<\d+>}', name: 'positionnement_list')]
    public function index(PositionnementRepository $positionnementRepository, PaginatorInterface $paginator, Request $request, int $page = 1): Response
    {
        $positionnements = $paginator->paginate(
            $positionnementRepository->findAllQuery(),
            $page, // Numéro de la page actuelle
            6 // Nombre d'éléments par page
        );

        return $this->render('positionnement/ListePositionnements.html.twig', [
            'positionnements' => $positionnements,
        ]);
    }

    // Ajout d'un nouveau positionnement
    #[Route('/positionnement/add', name: 'positionnement_add', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $positionnement = new Positionnement();
        $form = $this->createForm(PositionnementType::class, $positionnement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($positionnement);
            $entityManager->flush();

            $this->addFlash('success', 'Positionnement ajouté avec succès.');
            return $this->redirectToRoute('positionnement_list');
        }

        return $this->render('positionnement/AjouterPositionnement.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Affichage d'un positionnement spécifique
    #[Route('/positionnement/view/{id}', name: 'positionnement_view')]
    public function view(Positionnement $positionnement): Response
    {
        return $this->render('positionnement/VoirPositionnement.html.twig', [
            'positionnement' => $positionnement,
        ]);
    }

    // Modification d'un positionnement
    #[Route('/positionnement/edit/{id}', name: 'positionnement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Positionnement $positionnement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PositionnementType::class, $positionnement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Positionnement modifié avec succès.');
            return $this->redirectToRoute('positionnement_list');
        }

        return $this->render('positionnement/ModifierPositionnement.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Mise à jour de la progression d'un positionnement
    #[Route('/positionnement/update_progression/{id}', name: 'positionnement_update_progression', methods: ['POST'])]
    public function updateProgression(Positionnement $positionnement, Request $request, EntityManagerInterface $entityManager): Response
    {
        $newProgression = $request->request->get('progression');
        if ($newProgression !== null) {
            $positionnement->setProgression((float)$newProgression);
            $entityManager->flush();

            $this->addFlash('success', 'Progression mise à jour avec succès.');
        } else {
            $this->addFlash('error', 'Veuillez spécifier une nouvelle progression.');
        }

        return $this->redirectToRoute('positionnement_view', ['id' => $positionnement->getId()]);
    }

    // Suppression d'un positionnement
    #[Route('/positionnement/delete/{id}', name: 'positionnement_delete', methods: ['POST'])]
    public function delete(Positionnement $positionnement, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($positionnement);
        $entityManager->flush();

        $this->addFlash('success', 'Positionnement supprimé avec succès.');
        return $this->redirectToRoute('positionnement_list');
    }
}
