<?php

namespace App\Controller;

use App\Entity\MembreEquipe;
use App\Entity\MembreEquipeSearch;
use App\Form\MembreEquipeSearchType;
use App\Form\MembreEquipeType;
use App\Repository\MembreEquipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/MembreEquipe')]
class MembreEquipeController extends AbstractController
{
    // Liste des membres de l'équipe avec pagination et recherche
    #[Route('/Liste', name: 'liste_membre_equipe')]
    public function index(
        MembreEquipeRepository $membreEquipeRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        // Récupère le numéro de page depuis la query string, par défaut à 1
        $page = $request->query->getInt('page', 1);

        // Créer un objet de recherche (un objet pour gérer la recherche)
        $search = new MembreEquipeSearch();
        // Créer le formulaire de recherche (utilisation de MembreEquipeSearchType)
        $form = $this->createForm(MembreEquipeSearchType::class, $search);
        $form->handleRequest($request);

        // Créer la requête de base (toutes les données des membres d'équipe, triées par ID décroissant)
        $query = $membreEquipeRepository->createQueryBuilder('m')
            ->leftJoin('m.equipe', 'e')
            ->addSelect('e')
            ->leftJoin('m.fonction', 'f')
            ->addSelect('f')
            ->orderBy('m.id', 'DESC');

        // Appliquer le critère de recherche si le formulaire est soumis
        if ($form->isSubmitted() && $form->isValid()) {
            $searchTerm = $search->getSearchTerm();

            // Si un terme de recherche est fourni, appliquer le filtre sur nom, prénom, fonction et équipe
            if ($searchTerm) {
                $query->andWhere('m.nom LIKE :searchTerm OR m.prenom LIKE :searchTerm OR f.nomF LIKE :searchTerm OR e.nomEquipe LIKE :searchTerm')
                    ->setParameter('searchTerm', '%' . $searchTerm . '%');
            }
        }

        // Exécuter la requête pour récupérer les membres
        $membresQuery = $query->getQuery();

        // Appliquer la pagination sur les résultats
        $membres = $paginator->paginate(
            $membresQuery, // La requête des membres à paginer
            $page,         // Numéro de page récupéré via la query string
            7              // Nombre d'éléments par page
        );

        // Retourner la vue avec les résultats et le formulaire de recherche
        return $this->render('membreEquipe/ListeMembreEquipe.html.twig', [
            'form' => $form->createView(),
            'membres' => $membres,
        ]);
    }

    // Ajouter un membre d'équipe
    #[Route('/Ajout', name: 'ajout_membre_equipe', methods: ['GET', 'POST'])]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $membre = new MembreEquipe();
        $form = $this->createForm(MembreEquipeType::class, $membre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($membre);
            $entityManager->flush();
            $this->addFlash('success', 'Membre ajouté avec succès.');
            return $this->redirectToRoute('liste_membre_equipe');
        }

        return $this->render('membreEquipe/AjoutMembreEquipe.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Modifier un membre d'équipe
    #[Route('/Modifier/{id}', name: 'modifier_membre_equipe', methods: ['GET', 'POST'])]
    public function edit(Request $request, MembreEquipe $membre, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MembreEquipeType::class, $membre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Membre modifié avec succès.');
            return $this->redirectToRoute('liste_membre_equipe');
        }

        return $this->render('membreEquipe/ModifierMembreEquipe.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // Supprimer un membre d'équipe
    #[Route('/Supprimer/{id}', name: 'supprimer_membre_equipe', methods: ['POST'])]
    public function delete(Request $request, MembreEquipe $membre, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $membre->getId(), $request->request->get('_token'))) {
            $entityManager->remove($membre);
            $entityManager->flush();
            $this->addFlash('success', 'Membre supprimé avec succès.');
        }

        return $this->redirectToRoute('liste_membre_equipe', $request->query->all());
    }

    // Afficher les détails d'un membre d'équipe
    #[Route('/Voir/{id}', name: 'affiche_membre_equipe')]
    public function view(MembreEquipe $membre): Response
    {
        return $this->render('membreEquipe/VoirMembreEquipe.html.twig', [
            'membreEquipe' => $membre,
        ]);
    }
}
