<?php

namespace App\Controller;

use App\Repository\ProjetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(ProjetRepository $projetRepository): Response
    {
        $derniersProjets = $projetRepository->findLastProjects(5);

        // Fetch tasks for Gantt chart
        $projets = $projetRepository->findAllTasksWithProjects();
        $tasksForGantt = [];
        foreach ($projets as $projet) {
            foreach ($projet->getTaches() as $tache) {
                if ($tache->getDateDebut() && $tache->getDateFin()) {
                    $tasksForGantt[] = [
                        'id' => 'task-' . $tache->getId(),
                        'name' => $tache->getNomT() . ' (' . $projet->getNomP() . ')',
                        'start' => $tache->getDateDebut()->format('Y-m-d'),
                        'end' => $tache->getDateFin()->format('Y-m-d'),
                        'progress' => $tache->getAvancement() ?? 0,
                        'dependencies' => '', // Add if tasks have dependencies
                    ];
                }
            }
        }

        return $this->render('dashboard/index.html.twig', [
            'projetsTotal' => $projetRepository->countTotal(),
            'projetsEnCours' => $projetRepository->countByStatusSingle('En cours'),
            'projetsTermines' => $projetRepository->countByStatusSingle('Terminé'),
            'projetsLivre' => $projetRepository->countByStatusSingle('Livré'),
            'derniersProjets' => $derniersProjets,
            'projetsNoms' => array_column(
                array_map(fn($p) => ['nom' => $p->getNomP()], $derniersProjets),
                'nom'
            ),
            'projetsAvancements' => array_column(
                array_map(fn($p) => ['avancement' => $p->getAvancement()], $derniersProjets),
                'avancement'
            ),
            'tasksForGantt' => $tasksForGantt,
        ]);
    }
}