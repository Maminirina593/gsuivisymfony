<?php

namespace App\Controller;

use App\Entity\Individu;
use App\Entity\IndividuSearch;
use App\Form\IndividuSearchType;
use App\Form\IndividuType;
use App\Repository\IndividuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class IndividuController extends AbstractController
{
    // Liste des individus avec pagination et recherche
    #[Route('/individu/Liste/{page<\d+>?1}', name: 'individu_list')]
    public function index(
        IndividuRepository $individuRepository,
        PaginatorInterface $paginator,
        Request $request,
        int $page = 1
    ): Response {
        // Créer un objet de recherche
        $search = new IndividuSearch();
        $form = $this->createForm(IndividuSearchType::class, $search);
        $form->handleRequest($request);

        // Créer la requête de base et ajouter le tri par id décroissant
        $query = $individuRepository->createQueryBuilder('i')
            ->leftJoin('i.fonction', 'f')
            ->addSelect('f')
            ->orderBy('i.id', 'DESC'); // Tri par id décroissant

        // Appliquer les critères de recherche si le formulaire est soumis
        if ($form->isSubmitted() && $form->isValid()) {
            $searchTerm = $search->getSearchTerm();

            if ($searchTerm) {
                $query->andWhere('i.nom LIKE :searchTerm OR i.prenom LIKE :searchTerm OR f.nomF LIKE :searchTerm')
                    ->setParameter('searchTerm', '%' . $searchTerm . '%');
            }
        }

        // Exécuter la requête pour récupérer les individus
        $individusQuery = $query->getQuery();

        // Appliquer la pagination
        $individus = $paginator->paginate(
            $individusQuery, // La requête des individus
            $page,           // Le numéro de page
            7                // Nombre d'éléments par page
        );

        // Retourner la vue avec les résultats et le formulaire de recherche
        return $this->render('individu/ListeIndividu.html.twig', [
            'form' => $form->createView(),
            'individus' => $individus,
        ]);
    }

    // Ajouter un individu
    #[Route('/individu/Ajout', name: 'ajout_individu', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel individu
        $individu = new Individu();
        $form = $this->createForm(IndividuType::class, $individu);
        $form->handleRequest($request);

        // Gérer la soumission du formulaire
        if ($form->isSubmitted() && $form->isValid()) {
            // Persister l'individu dans la base de données
            $entityManager->persist($individu);
            $entityManager->flush();

            // Ajouter un message flash de succès
            $this->addFlash('success', 'Individu ajouté avec succès.');

            // Rediriger vers la liste des individus
            return $this->redirectToRoute('individu_list');
        }

        // Afficher le formulaire d'ajout
        return $this->render('individu/AjoutIndividu.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Modifier un individu
    #[Route('/individu/Modifier/{id}', name: 'modifier_individu', methods: ['GET', 'POST'])]
    public function edit(Request $request, Individu $individu, EntityManagerInterface $entityManager): Response
    {
        // Créer le formulaire d'édition pour l'individu
        $form = $this->createForm(IndividuType::class, $individu);
        $form->handleRequest($request);

        // Gérer la soumission du formulaire
        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarder les modifications
            $entityManager->flush();

            // Ajouter un message flash de succès
            $this->addFlash('success', 'Individu modifié avec succès.');

            // Rediriger vers la liste des individus
            return $this->redirectToRoute('individu_list');
        }

        // Afficher le formulaire d'édition
        return $this->render('individu/ModifierIndividu.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Supprimer un individu
    #[Route('/individu/Supprimer/{id}', name: 'individu_delete', methods: ['POST'])]
    public function delete(Request $request, Individu $individu, EntityManagerInterface $entityManager): Response
    {
        // Vérifier le token CSRF pour la sécurité
        if ($this->isCsrfTokenValid('delete' . $individu->getId(), $request->request->get('_token'))) {
            // Supprimer l'individu de la base de données
            $entityManager->remove($individu);
            $entityManager->flush();

            // Ajouter un message flash de succès
            $this->addFlash('success', 'Individu supprimé avec succès.');
        }

        // Rediriger vers la liste des individus (en conservant les paramètres de recherche et de pagination)
        return $this->redirectToRoute('individu_list', $request->query->all());
    }

    // Afficher les détails d'un individu
    #[Route('/individu/Voir/{id}', name: 'individu_view')]
    public function view(Individu $individu): Response
    {
        // Afficher les détails de l'individu
        return $this->render('individu/VoirIndividu.html.twig', [
            'individu' => $individu,
        ]);
    }
}