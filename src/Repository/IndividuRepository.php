<?php
namespace App\Repository;

use App\Entity\Individu;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class IndividuRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Individu::class);
    }

    // Trouver tous les individus triés par nom
    public function findAllIndividus(): array
    {
        return $this->createQueryBuilder('i')
            ->orderBy('i.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    // Trouver un individu par son ID
    public function findById(int $id): ?Individu
    {
        return $this->find($id);
    }

    // Recherche par nom et prénom
    public function findBySearchTerm(?string $nom, ?string $prenom, $fonction = null): array
    {
        $queryBuilder = $this->createQueryBuilder('i')
            ->leftJoin('i.fonction', 'f')
            ->addSelect('f');

        if ($nom) {
            $queryBuilder->andWhere('i.nom LIKE :nom')
                ->setParameter('nom', '%' . $nom . '%');
        }

        if ($prenom) {
            $queryBuilder->andWhere('i.prenom LIKE :prenom')
                ->setParameter('prenom', '%' . $prenom . '%');
        }

        if ($fonction) {
            $queryBuilder->andWhere('i.fonction = :fonction')
                ->setParameter('fonction', $fonction);
        }

        return $queryBuilder
            ->orderBy('i.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // Sauvegarde d'un individu
    public function save(Individu $individu, bool $flush = true): void
    {
        $this->_em->persist($individu);
        if ($flush) {
            $this->_em->flush();
        }
    }

    // Suppression d'un individu
    public function delete(Individu $individu, bool $flush = true): void
    {
        $this->_em->remove($individu);
        if ($flush) {
            $this->_em->flush();
        }
    }
}