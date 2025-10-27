<?php
namespace App\Controller;

use App\Entity\Fonction;
use App\Form\FonctionType;
use App\Repository\FonctionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class FonctionController extends AbstractController
{
    // Affichage de la liste des fonctions avec recherche, pagination et tri par ID
    // La route ne contient plus le paramètre de page dans le chemin.
    #[Route('/fonction/Liste', name: 'fonction_list')]
    public function index(FonctionRepository $fonctionRepository, PaginatorInterface $paginator, Request $request): Response
    {
        // Récupérer le numéro de page depuis la query string, par défaut à 1
        $page = $request->query->getInt('page', 1);

        // Récupérer la valeur du champ de recherche depuis la requête (GET)
        $search = $request->query->get('search', '');

        // Récupérer les fonctions paginées avec recherche
        $query = $fonctionRepository->findAllQueryWithSearch($search);

        // Tri par ID décroissant
        $query->orderBy('f.id', 'DESC');

        // Paginer les résultats
        $fonctions = $paginator->paginate(
            $query,      // Query à paginer
            $page,       // Numéro de la page actuelle
            7            // Nombre d'éléments par page
        );

        return $this->render('fonction/ListeFonction.html.twig', [
            'fonctions' => $fonctions,
            'search' => $search, // Passer le terme de recherche à la vue
        ]);
    }

    // Ajout d'une nouvelle fonction
    #[Route('/fonction/Ajout', name: 'fonction_ajout', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $fonction = new Fonction();
        $form = $this->createForm(FonctionType::class, $fonction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Enregistrer la nouvelle fonction
            $entityManager->persist($fonction);
            $entityManager->flush();

            $this->addFlash('success', 'Fonction ajoutée avec succès.');

            return $this->redirectToRoute('fonction_list');
        }

        return $this->render('fonction/AjoutFonction.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Suppression d'une fonction
    #[Route('/fonction/Supprimer/{id}', name: 'fonction_delete', methods: ['POST'])]
    public function delete(Fonction $fonction, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($fonction);
        $entityManager->flush();

        $this->addFlash('success', 'Fonction supprimée avec succès.');

        return $this->redirectToRoute('fonction_list');
    }

    // Affichage d'une fonction spécifique
    #[Route('/fonction/Voir/{id}', name: 'fonction_view')]
    public function view(Fonction $fonction): Response
    {
        return $this->render('fonction/VoirFonction.html.twig', [
            'fonction' => $fonction,
        ]);
    }

    // Modification d'une fonction
    #[Route('/fonction/Modifier/{id}', name: 'fonction_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Fonction $fonction, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(FonctionType::class, $fonction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder les modifications
            $entityManager->flush();

            $this->addFlash('success', 'Fonction modifiée avec succès.');

            return $this->redirectToRoute('fonction_list');
        }

        return $this->render('fonction/ModifierFonction.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
