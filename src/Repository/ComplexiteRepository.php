<?php

namespace App\Repository;

use App\Entity\Complexite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Complexite>
 */
class ComplexiteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Complexite::class);
    }

    /**
     * Retourne un QueryBuilder pour récupérer toutes les complexités, triées par ID.
     */
    public function findAllQuery(): QueryBuilder
    {
        return $this->createQueryBuilder('c')
            ->orderBy('c.id', 'ASC');  // Tri par ID de la complexité
    }

    // Ajoutez d'autres méthodes personnalisées si nécessaire, par exemple :
    
    /**
     * Trouve une complexité par son DegréC
     */
    public function findByDegreC($degreC)
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.DegreC = :degreC')
            ->setParameter('degreC', $degreC)
            ->getQuery()
            ->getResult();
    }
}
