<?php

namespace App\Controller;

use App\Service\ProjectStatisticsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardAdminController extends AbstractController
{
    #[Route('/DashboardAdmin', name: 'app_admindashboard')]
    public function index(ProjectStatisticsService $statsService): Response
    {
        $stats = $statsService->getProjectsCountByStatus();
        
        return $this->render('DashboardAdmin/IndexAdmin.html.twig', [
            'projetsEnCours' => $stats['En cours'],
            'projetsTermines' => $stats['Terminé'],
            'projetsLivre' => $stats['Livré'],
            'totalProjets' => array_sum($stats)
        ]);
    }
}