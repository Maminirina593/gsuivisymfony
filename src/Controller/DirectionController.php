<?php

namespace App\Controller;

use App\Entity\Direction;
use App\Form\DirectionType;
use App\Form\DirectionSearchType;
use App\Repository\DirectionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/direction')]
class DirectionController extends AbstractController
{
    /**
     * Liste des directions avec pagination, recherche et tri par ordre décroissant.
     */
    #[Route('/Liste/{page<\d+>?1}', name: 'liste_direction')]
    public function index(DirectionRepository $directionRepository, PaginatorInterface $paginator, Request $request, int $page = 1): Response
    {
        // Créer le formulaire de recherche
        $form = $this->createForm(DirectionSearchType::class);
        $form->handleRequest($request);

        // Récupérer la valeur du champ de recherche
        $search = $form->get('nomDirection')->getData();
       

        // Récupérer les directions paginées avec recherche
        $query = $directionRepository->findAllQueryWithSearch($search);

        // Tri par ID décroissant
        $query->orderBy('d.id', 'DESC');

        // Paginer les résultats
        $directions = $paginator->paginate(
            $query,      // Query à paginer
            $page,       // Numéro de la page actuelle
            7            // Nombre d'éléments par page
        );

        return $this->render('direction/ListeDirection.html.twig', [
            'directions' => $directions,
            'search' => $search, // Passer le terme de recherche à la vue
            'form' => $form->createView(), // Passer le formulaire à la vue
        ]);
    }

    /**
     * Ajout d'une nouvelle direction.
     */
    #[Route('/Ajout', name: 'ajout_direction', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $direction = new Direction();
        $form = $this->createForm(DirectionType::class, $direction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer la nouvelle direction
            $entityManager->persist($direction);
            $entityManager->flush();

            $this->addFlash('success', 'Direction ajoutée avec succès.');

            return $this->redirectToRoute('liste_direction');
        }

        return $this->render('direction/AjoutDirection.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * Suppression d'une direction.
     */
    #[Route('/Supprimer/{id}', name: 'supprimer_direction', methods: ['POST'])]
    public function delete(Direction $direction, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($direction);
        $entityManager->flush();

        $this->addFlash('success', 'Direction supprimée avec succès.');
        return $this->redirectToRoute('liste_direction');
    }

    /**
     * Affichage des détails d'une direction.
     */
    #[Route('/Voir/{id}', name: 'affiche_direction')]
    public function view(Direction $direction): Response
    {
        return $this->render('direction/VoirDirection.html.twig', [
            'direction' => $direction,
        ]);
    }

    /**
     * Modification d'une direction existante.
     */
    #[Route('/Modifier/{id}', name: 'modifier_direction', methods: ['GET', 'POST'])]
    public function edit(Request $request, Direction $direction, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DirectionType::class, $direction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder les modifications
            $entityManager->flush();

            $this->addFlash('success', 'Direction modifiée avec succès.');

            return $this->redirectToRoute('liste_direction');
        }

        return $this->render('direction/ModifierDirection.html.twig', [
            'form' => $form->createView(),
            'direction' => $direction,
        ]);
    }

    /**
     * Récupérer les directions par type via AJAX.
     */
    #[Route('/get_directions', name: 'get_directions', methods: ['GET'])]
    public function getDirections(Request $request, DirectionRepository $directionRepository): JsonResponse
    {
        $type = $request->query->get('type');

        $directions = $directionRepository->findBy(['typeDirection' => $type]);

        $result = [];
        foreach ($directions as $direction) {
            $result[] = [
                'id' => $direction->getId(),
                'nomDirection' => $direction->getNomDirection(),
            ];
        }

        return new JsonResponse($result);
    }
}