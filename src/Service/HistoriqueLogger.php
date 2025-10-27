<?php
namespace App\Service;

use App\Entity\Historique;
use App\Entity\Projet;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Security;

class HistoriqueLogger
{
    private EntityManagerInterface $em;
    private Security $security;

    public function __construct(EntityManagerInterface $em, Security $security)
    {
        $this->em = $em;
        $this->security = $security;
    }

    public function log(string $action, ?Projet $projet = null): void
    {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            return;
        }

        $historique = new Historique();
        $historique->setAction($action);
        $historique->setDateAction(new \DateTime());
        $historique->setUtilisateur($user);
        $historique->setProjet($projet);

        $this->em->persist($historique);
        $this->em->flush();
    }
}
