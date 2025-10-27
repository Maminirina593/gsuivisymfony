<?php

namespace App\Service;

use App\Repository\ProjetRepository;

class ProjectStatisticsService
{
    public function __construct(
        private ProjetRepository $projetRepository
    ) {}

    /**
     * Récupère les comptages de projets par statut
     * @return array<string, int>
     */
    public function getProjectsCountByStatus(): array
    {
        return $this->projetRepository->countByStatus();
    }
}