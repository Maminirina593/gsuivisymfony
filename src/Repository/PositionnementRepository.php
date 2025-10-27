<?php

namespace App\Repository;

use App\Entity\Positionnement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Positionnement>
 */
class PositionnementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Positionnement::class);
    }

    /**
     * Retourne un QueryBuilder pour récupérer tous les positionnements, triés par ID.
     */
    public function findAllQuery(): QueryBuilder
    {
        return $this->createQueryBuilder('p')
            ->orderBy('p.id', 'ASC');  // Tri par ID du positionnement
    }

    // Ajoutez d'autres méthodes personnalisées si nécessaire, par exemple :
    
    /**
     * Trouve un positionnement par son ID.
     */
    public function findById($id)
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve tous les positionnements d'une tâche spécifique, triés par date de positionnement.
     */
    public function findByTache($tacheId)
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.tache = :tacheId')
            ->setParameter('tacheId', $tacheId)
            ->orderBy('p.datePositionnement', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les positionnements ayant une progression supérieure à un certain pourcentage.
     */
    public function findPositionnementsByProgressionSuperieure(float $progression)
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.progression > :progression')
            ->setParameter('progression', $progression)
            ->getQuery()
            ->getResult();
    }
}
