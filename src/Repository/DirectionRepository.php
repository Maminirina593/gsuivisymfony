<?php

namespace App\Repository;

use App\Entity\Direction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

class DirectionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Direction::class);
    }

    /**
     * Méthode pour récupérer toutes les directions avec une recherche par nom.
     */
    public function findAllQueryWithSearch(string $search = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('d');

        if ($search) {
            $qb->andWhere('d.nomDirection LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        return $qb;
    }

    // Ajoutez d'autres méthodes spécifiques si nécessaire
}