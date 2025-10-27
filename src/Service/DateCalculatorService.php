<?php

namespace App\Service;

use App\Entity\Projet;

class DateCalculatorService
{
    /**
     * Calcule la durée en jours entre la date de début et la date de fin d'un projet
     * 
     * @param Projet $projet
     * @return int
     */
    public function calculateProjectDuration(Projet $projet): int
    {
        if ($projet->getDateDebut() && $projet->getDateFin()) {
            $interval = $projet->getDateDebut()->diff($projet->getDateFin());
            return $interval->days; // Retourne la durée en jours
        }
        
        return 0; // Si la date de début ou de fin n'est pas définie
    }

    /**
     * Met à jour la durée d'un projet basé sur les dates de début et de fin
     * 
     * @param Projet $projet
     * @return void
     */
    public function updateProjectDuration(Projet $projet): void
    {
        $duree = $this->calculateProjectDuration($projet);
        $projet->setDuree($duree);
    }
}
