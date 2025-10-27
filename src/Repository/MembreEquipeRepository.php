<?php

namespace App\Repository;

use App\Entity\MembreEquipe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;

/**
 * @extends ServiceEntityRepository<MembreEquipe>
 *
 * @method MembreEquipe|null find($id, $lockMode = null, $lockVersion = null)
 * @method MembreEquipe|null findOneBy(array $criteria, array $orderBy = null)
 * @method MembreEquipe[]    findAll()
 * @method MembreEquipe[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MembreEquipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MembreEquipe::class);
    }

    /**
     * Ajouter un membre d'équipe dans la base de données.
     */
    public function add(MembreEquipe $membreEquipe, bool $flush = true): void
    {
        $this->getEntityManager()->persist($membreEquipe);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Supprimer un membre d'équipe.
     */
    public function remove(MembreEquipe $membreEquipe, bool $flush = true): void
    {
        $this->getEntityManager()->remove($membreEquipe);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Recherche dynamique des membres par nom, prénom, équipe ou fonction.
     */
    public function search(string $searchTerm): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.equipe', 'e')  // Jointure avec l'entité "Equipe"
            ->leftJoin('m.fonction', 'f')  // Jointure avec l'entité "Fonction"
            ->where('m.nom LIKE :searchTerm OR m.prenom LIKE :searchTerm')  // Recherche par nom ou prénom
            ->orWhere('e.nomEquipe LIKE :searchTerm')  // Recherche par nom d'équipe
            ->orWhere('f.nomF LIKE :searchTerm')  // Recherche par fonction
            ->setParameter('searchTerm', '%' . $searchTerm . '%')  // Paramètre de recherche
            ->orderBy('e.nomEquipe', 'ASC')  // Tri par nom d'équipe
            ->distinct()  // Evite les doublons
            ->getQuery()
            ->getResult();  // Retourne les résultats
    }

    /**
     * Retourne une requête pour récupérer tous les membres d'équipe (utile pour la pagination).
     */
    public function findAllQuery(): Query
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.fonction', 'f')  // Chargement de la fonction
            ->addSelect('f')  // Sélection de la fonction pour éviter les requêtes supplémentaires
            ->orderBy('m.nom', 'ASC')
            ->getQuery();
    }
}
