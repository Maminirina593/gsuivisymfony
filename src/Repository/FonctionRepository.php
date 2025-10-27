<?php
namespace App\Repository;
use App\Entity\Fonction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

class FonctionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fonction::class);
    }

    /**
     * Méthode pour récupérer toutes les fonctions avec possibilité de recherche.
     */
    public function findAllQueryWithSearch(?string $search): QueryBuilder
    {
        $qb = $this->createQueryBuilder('f');

        if ($search) {
            $qb->andWhere('f.nomF LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        $qb->orderBy('f.nomF', 'ASC');  

        return $qb;
    }
}
