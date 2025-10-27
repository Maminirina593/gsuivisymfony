<?php

namespace App\Repository;

use App\Entity\Tache;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TacheRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tache::class);
    }

    /**
     * Rechercher des tâches par critères
     *
     * @param string|null $searchTerm Mot-clé pour la recherche
     * @param \DateTime|null $dateDebut Filtrer par date de début
     * @param \DateTime|null $dateFin Filtrer par date de fin
     * @return \Doctrine\ORM\QueryBuilder Retourne un QueryBuilder pour les tâches correspondant aux critères
     */
    public function findByCriteria(
        ?string $searchTerm,
        ?\DateTime $dateDebut,
        ?\DateTime $dateFin
    ): \Doctrine\ORM\QueryBuilder {
        $queryBuilder = $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('t.direction', 'd')
            ->leftJoin('t.equipe', 'e')
            ->leftJoin('t.individus', 'i')
            ->leftJoin('t.statut', 's') // Jointure avec l'entité Statut
            ->orderBy('t.id', 'DESC'); // Tri par id décroissant

        // Recherche par mot-clé sur plusieurs champs
        if ($searchTerm) {
            $searchTerm = '%' . $searchTerm . '%';
            $queryBuilder->andWhere(
                $queryBuilder->expr()->orX(
                    $queryBuilder->expr()->like('t.nomT', ':term'),
                    $queryBuilder->expr()->like('p.nomP', ':term'),
                    $queryBuilder->expr()->like('d.nomDirection', ':term'),
                    $queryBuilder->expr()->like('d.typeDirection', ':term'),
                    $queryBuilder->expr()->like('e.nomEquipe', ':term'),
                    $queryBuilder->expr()->like('i.nom', ':term'),
                    $queryBuilder->expr()->like('i.prenom', ':term'),
                    $queryBuilder->expr()->like('s.libelleS', ':term'), // Recherche sur Statut.libelleS
                    $queryBuilder->expr()->like('t.complexite', ':term')
                )
            )->setParameter('term', $searchTerm);

            // Débogage : afficher la requête SQL et les paramètres
            dump($queryBuilder->getQuery()->getSQL());
            dump($queryBuilder->getParameters());
        }

        // Filtrer par date de début
        if ($dateDebut) {
            $queryBuilder->andWhere('t.dateDebut >= :dateDebut')
                ->setParameter('dateDebut', $dateDebut);
        }

        // Filtrer par date de fin
        if ($dateFin) {
            $queryBuilder->andWhere('t.dateFin <= :dateFin')
                ->setParameter('dateFin', $dateFin);
        }

        return $queryBuilder;
    }

    /**
     * Rechercher les tâches associées à une direction spécifique
     *
     * @param string $typeDirection Type de direction (interne ou externe)
     * @return Tache[] Retourne un tableau de tâches filtrées par direction
     */
    public function findByDirectionType(string $typeDirection): array
    {
        $queryBuilder = $this->createQueryBuilder('t')
            ->join('t.direction', 'd')
            ->andWhere('d.typeDirection = :typeDirection')
            ->setParameter('typeDirection', $typeDirection)
            ->orderBy('t.id', 'DESC'); // Tri par id décroissant

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * Méthode personnalisée pour paginer les tâches
     *
     * @param int $pageNum Numéro de la page
     * @param int $pageSize Nombre d'éléments par page
     * @return Tache[] Retourne un tableau de tâches paginées
     */
    public function paginate(int $pageNum, int $pageSize): array
    {
        $queryBuilder = $this->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC'); // Tri par id décroissant

        return $queryBuilder
            ->setFirstResult(($pageNum - 1) * $pageSize)
            ->setMaxResults($pageSize)
            ->getQuery()
            ->getResult();
    }
}
