<?php

namespace App\Repository;

use App\Entity\Statut;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

class StatutRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Statut::class);
    }

    /**
     * Méthode pour récupérer tous les statuts avec possibilité de recherche.
     *
     * @param string|null $search Le terme de recherche (optionnel)
     * @return QueryBuilder
     */
    public function findAllQueryWithSearch(?string $search): QueryBuilder
    {
        $qb = $this->createQueryBuilder('s'); // 's' est l'alias pour l'entité Statut

        // Si une recherche est effectuée sur le libellé du statut
        if ($search) {
            $qb->andWhere('s.libelleS LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        $qb->orderBy('s.libelleS', 'ASC');  // Trier par libellé du statut

        return $qb;
    }
}