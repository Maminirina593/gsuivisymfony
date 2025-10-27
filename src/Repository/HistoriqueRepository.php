<?php
namespace App\Repository;

use App\Entity\Historique;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class HistoriqueRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Historique::class);
    }

    // Exemple de méthode pour récupérer l'historique par projet
    public function findByProjet($projetId)
    {
        return $this->createQueryBuilder('h')
            ->andWhere('h.projet = :projetId')
            ->setParameter('projetId', $projetId)
            ->orderBy('h.dateAction', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
