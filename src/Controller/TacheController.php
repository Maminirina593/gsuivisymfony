<?php

namespace App\Controller;

use App\Entity\Tache;
use App\Entity\TacheSearch;
use App\Enum\ExecutionType;
use App\Form\TacheSearchType;
use App\Form\TacheType;
use App\Repository\TacheRepository;
use App\Repository\DirectionRepository;
use App\Repository\EquipeRepository;
use App\Repository\IndividuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TacheController extends AbstractController
    {
        #[Route('/tache/Liste', name: 'tache_list')]
    public function index(
        TacheRepository $tacheRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        $search = new TacheSearch();
        $form = $this->createForm(TacheSearchType::class, $search);
        $form->handleRequest($request);

        $queryBuilder = $tacheRepository->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('t.direction', 'd')
            ->leftJoin('t.equipe', 'e')
            ->leftJoin('t.statut', 's')
            ->leftJoin('t.individus', 'i')
            ->orderBy('t.id', 'DESC');

        if ($form->isSubmitted() && $form->isValid()) {
            if ($search->getSearchTerm()) {
                $term = '%' . $search->getSearchTerm() . '%';
                $queryBuilder->andWhere(
                    $queryBuilder->expr()->orX(
                        't.nomT LIKE :term',
                        'p.nomP LIKE :term',
                        'd.nomDirection LIKE :term',
                        'd.typeDirection LIKE :term',
                        'e.nomEquipe LIKE :term',
                        'i.nom LIKE :term',
                        'i.prenom LIKE :term',
                        's.libelleS LIKE :term',
                        't.complexite LIKE :term'
                    )
                )->setParameter('term', $term);
            }

            if ($search->getDateDebut()) {
                $queryBuilder->andWhere('t.dateDebut >= :start')
                    ->setParameter('start', $search->getDateDebut());
            }

            if ($search->getDateFin()) {
                $queryBuilder->andWhere('t.dateFin <= :end')
                    ->setParameter('end', $search->getDateFin());
            }
        }

        // Récupération du numéro de page dans l’URL : ?page=1, ?page=2, etc.
        $page = $request->query->getInt('page', 1);

        // Pagination avec 7 résultats par page
        $taches = $paginator->paginate(
            $queryBuilder, // ✅ On passe bien le QueryBuilder, pas getQuery()
            $page,
            6
        );

        return $this->render('tache/ListeTache.html.twig', [
            'form' => $form->createView(),
            'taches' => $taches,
        ]);
    }

    #[Route('/tache/Ajout', name: 'tache_add', methods: ['GET', 'POST'])]
    public function add(
        Request $request,
        EntityManagerInterface $entityManager,
        DirectionRepository $directionRepository,
        EquipeRepository $equipeRepository,
        IndividuRepository $individuRepository
    ): Response {
        $tache = new Tache();

        // Injection de l'EntityManager dans le formulaire
        $form = $this->createForm(TacheType::class, $tache, [
            'em' => $entityManager,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $executorId = $form->get('executor')->getData();

            if ($tache->getExecution() === ExecutionType::EQUIPE) {
                $tache->setEquipe(null);
                $tache->getIndividus()->clear();

                $equipe = $equipeRepository->find($executorId);
                if (!$equipe) {
                    $this->addFlash('error', 'Équipe invalide.');
                    return $this->redirectToRoute('tache_add');
                }
                $tache->setEquipe($equipe);
            } elseif ($tache->getExecution() === ExecutionType::INDIVIDU) {
                $tache->setEquipe(null);
                $tache->getIndividus()->clear();

                $individu = $individuRepository->find($executorId);
                if (!$individu) {
                    $this->addFlash('error', 'Individu invalide.');
                    return $this->redirectToRoute('tache_add');
                }
                $tache->addIndividu($individu);
            }

            $entityManager->persist($tache);
            $entityManager->flush();

            $this->addFlash('success', 'Tâche ajoutée avec succès.');
            return $this->redirectToRoute('tache_list');
        }

        return $this->render('tache/AjoutTache.html.twig', [
            'form' => $form->createView(),
            'directions' => $directionRepository->findAll(),
            'equipes' => $equipeRepository->findAll(),
            'individus' => $individuRepository->findAll(),
        ]);
    }

    #[Route('/tache/Modifier/{id}', name: 'tache_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Tache $tache,
        EntityManagerInterface $entityManager,
        DirectionRepository $directionRepository,
        EquipeRepository $equipeRepository,
        IndividuRepository $individuRepository
    ): Response {
        // Injection de l'EntityManager dans le formulaire
        $form = $this->createForm(TacheType::class, $tache, [
            'em' => $entityManager,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $executorId = $form->get('executor')->getData();

            if ($tache->getExecution() === ExecutionType::EQUIPE) {
                $tache->setEquipe(null);
                $tache->getIndividus()->clear();

                $equipe = $equipeRepository->find($executorId);
                if (!$equipe) {
                    $this->addFlash('error', 'Équipe invalide.');
                    return $this->redirectToRoute('tache_edit', ['id' => $tache->getId()]);
                }
                $tache->setEquipe($equipe);
            } elseif ($tache->getExecution() === ExecutionType::INDIVIDU) {
                $tache->setEquipe(null);
                $tache->getIndividus()->clear();

                $individu = $individuRepository->find($executorId);
                if (!$individu) {
                    $this->addFlash('error', 'Individu invalide.');
                    return $this->redirectToRoute('tache_edit', ['id' => $tache->getId()]);
                }
                $tache->addIndividu($individu);
            }

            $entityManager->flush();
            $this->addFlash('success', 'Tâche modifiée avec succès.');
            return $this->redirectToRoute('tache_list');
        }

        return $this->render('tache/ModifierTache.html.twig', [
            'form' => $form->createView(),
            'tache' => $tache,
            'directions' => $directionRepository->findAll(),
            'equipes' => $equipeRepository->findAll(),
            'individus' => $individuRepository->findAll(),
        ]);
    }

    #[Route('/tache/Supprimer/{id}', name: 'tache_delete', methods: ['POST'])]
    public function delete(Request $request, Tache $tache, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $tache->getId(), $request->request->get('_token'))) {
            $entityManager->remove($tache);
            $entityManager->flush();

            $this->addFlash('success', 'Tâche supprimée avec succès.');
        }

        return $this->redirectToRoute('tache_list');
    }

    #[Route('/tache/Voir/{id}', name: 'tache_view', methods: ['GET'])]
    public function view(Tache $tache): Response
    {
        return $this->render('tache/VoirTache.html.twig', [
            'tache' => $tache,
        ]);
    }
}
