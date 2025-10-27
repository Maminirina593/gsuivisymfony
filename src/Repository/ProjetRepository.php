<?php

namespace App\Repository;

use App\Entity\Projet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProjetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Projet::class);
    }

    /**
     * Récupère un projet avec ses tâches associées (optimisé pour l'affichage)
     */
    public function findWithTaches(int $id): ?Projet
    {
        return $this->createQueryBuilder('p')
            ->addSelect('t', 's', 'c')
            ->leftJoin('p.taches', 't')
            ->leftJoin('p.statut', 's')
            ->leftJoin('p.categorie', 'c')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Compte les projets par statut
     * @return array<string, int> Tableau associatif [statut => nombre]
     */
    public function countByStatus(): array
    {
        $results = $this->createQueryBuilder('p')
            ->select('s.libelleS as status, COUNT(p.id) as count')
            ->join('p.statut', 's')
            ->where('s.libelleS IN (:statuses)')
            ->setParameter('statuses', ['En cours', 'Terminé', 'Livré'])
            ->groupBy('s.libelleS')
            ->getQuery()
            ->getResult();

        $counts = array_fill_keys(['En cours', 'Terminé', 'Livré'], 0);
        foreach ($results as $result) {
            $counts[$result['status']] = (int)$result['count'];
        }

        return $counts;
    }

    /**
     * Compte les projets pour un statut spécifique
     * @param string $status Le libellé du statut (ex: 'En cours', 'Terminé', 'Livré')
     * @return int Nombre de projets avec ce statut
     */
    public function countByStatusSingle(string $status): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->join('p.statut', 's')
            ->where('s.libelleS = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Trouve les derniers projets créés avec leurs relations
     */
    public function findLastProjects(int $max = 5): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('s', 'c')
            ->leftJoin('p.statut', 's')
            ->leftJoin('p.categorie', 'c')
            ->orderBy('p.dateDebut', 'DESC')
            ->setMaxResults($max)
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche avancée avec jointures optimisées
     */
    public function search(array $searchData): array
    {
        $qb = $this->createQueryBuilder('p')
            ->addSelect('s', 'c')
            ->leftJoin('p.statut', 's')
            ->leftJoin('p.categorie', 'c');

        if (!empty($searchData['searchTerm'])) {
            $qb->andWhere('p.nomP LIKE :term OR c.libelleC LIKE :term OR s.libelleS LIKE :term')
               ->setParameter('term', '%' . $searchData['searchTerm'] . '%');
        }

        if (!empty($searchData['dateDebutSearch'])) {
            $qb->andWhere('p.dateDebut >= :dateDebut')
               ->setParameter('dateDebut', $searchData['dateDebutSearch']->format('Y-m-d'));
        }

        if (!empty($searchData['dateFinSearch'])) {
            $qb->andWhere('p.dateFin <= :dateFin')
               ->setParameter('dateFin', $searchData['dateFinSearch']->format('Y-m-d'));
        }

        return $qb->orderBy('p.id', 'DESC')
                 ->getQuery()
                 ->getResult();
    }

    /**
     * Statistiques complètes des projets
     */
    public function getProjectStats(): array
    {
        return [
            'total' => $this->countTotal(),
            'by_status' => $this->countByStatus(),
            'recent' => $this->findLastProjects()
        ];
    }

    /**
     * Trouve tous les projets triés par nom
     * @return Projet[]
     */
    public function findAllProjets(): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('s', 'c')
            ->leftJoin('p.statut', 's')
            ->leftJoin('p.categorie', 'c')
            ->orderBy('p.nomP', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre total de projets
     */
    public function countTotal(): int
    {
        return (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Sauvegarde un projet
     */
    public function save(Projet $projet, bool $flush = true): void
    {
        $this->getEntityManager()->persist($projet);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprime un projet
     */
    public function delete(Projet $projet, bool $flush = true): void
    {
        $this->getEntityManager()->remove($projet);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Récupère toutes les tâches avec les projets associés pour le Gantt
     */
    public function findAllTasksWithProjects(): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('t')
            ->leftJoin('p.taches', 't')
            ->where('t.dateDebut IS NOT NULL')
            ->andWhere('t.dateFin IS NOT NULL')
            ->orderBy('t.dateDebut', 'ASC')
            ->getQuery()
            ->getResult();
    }
}