<?php

namespace App\Repository;

use App\Entity\Execution;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Execution>
 */
class ExecutionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Execution::class);
    }

    /**
     * Retourne un QueryBuilder pour récupérer toutes les exécutions, triées par ID.
     */
    public function findAllQuery(): QueryBuilder
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.id', 'ASC'); // Tri par ID de l'exécution
    }

    // Ajoutez d'autres méthodes personnalisées si nécessaire, par exemple :

    /**
     * Trouve une exécution par son ModeE
     */
    public function findByModeE($modeE)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.ModeE = :modeE')
            ->setParameter('modeE', $modeE)
            ->getQuery()
            ->getResult();
    }
}
