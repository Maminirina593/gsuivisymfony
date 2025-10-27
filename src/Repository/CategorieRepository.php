<?php

namespace App\Repository;

use App\Entity\Categorie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Categorie>
 */
class CategorieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Categorie::class);
    }

    /**
     * Retourne un QueryBuilder pour récupérer toutes les catégories, triées par ID.
     */
    public function findAllQuery(): QueryBuilder
    {
        return $this->createQueryBuilder('c')
            ->orderBy('c.id', 'ASC');  // Tri par ID de la catégorie
    }

    /**
     * Trouve une catégorie par son LibelleC
     */
    public function findByLibelleC($libelleC)
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.LibelleC = :libelleC')
            ->setParameter('libelleC', $libelleC)
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne un QueryBuilder pour récupérer toutes les catégories avec recherche.
     */
    public function findAllQueryWithSearch(string $search): QueryBuilder
    {
        $queryBuilder = $this->createQueryBuilder('c');

        if ($search) {
            $queryBuilder->andWhere('c.libelleC LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        return $queryBuilder->orderBy('c.id', 'ASC'); // Tri par ID de la catégorie
    }
}