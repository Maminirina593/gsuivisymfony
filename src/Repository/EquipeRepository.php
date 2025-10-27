<?php
// src/Repository/EquipeRepository.php

namespace App\Repository;

use App\Entity\Equipe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Equipe>
 */
class EquipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Equipe::class);
    }

    /**
     * Retourne un QueryBuilder pour récupérer toutes les équipes, triées par ID.
     */
    public function findAllQuery(): QueryBuilder
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.id', 'DESC');  // Tri par ID de l'équipe
    }

    /**
     * Trouve une équipe par son nom.
     */
    public function findByNomEquipe($nomEquipe)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.nomEquipe = :nomEquipe')  // Assurez-vous que le nom de la propriété est correct
            ->setParameter('nomEquipe', $nomEquipe)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve une équipe par le nom du chef d'équipe.
     */
    public function findByChefEquipe($chefEquipe)
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.chefEquipe = :chefEquipe')  // Assurez-vous que le nom de la propriété est correct
            ->setParameter('chefEquipe', $chefEquipe)
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche dynamique des équipes par nom ou par chef.
     */
    public function searchEquipes($searchTerm = null): QueryBuilder
    {
        $queryBuilder = $this->createQueryBuilder('e');

        if ($searchTerm) {
            $queryBuilder->andWhere('e.nomEquipe LIKE :searchTerm')  // Assurez-vous que le nom de la propriété est correct
                         ->orWhere('e.chefEquipe LIKE :searchTerm')  // Assurez-vous que le nom de la propriété est correct
                         ->setParameter('searchTerm', '%' . $searchTerm . '%');
        }

        return $queryBuilder;
    }

    /**
     * Retourne un QueryBuilder pour récupérer toutes les équipes avec un terme de recherche.
     */
    public function findAllQueryWithSearch(string $search = ''): QueryBuilder
    {
        $qb = $this->createQueryBuilder('e');

        if ($search) {
            $qb->andWhere('e.nomEquipe LIKE :search')
               ->orWhere('e.chefEquipe LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        return $qb;
    }
}