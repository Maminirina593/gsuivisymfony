<?php
namespace App\EventSubscriber;

use App\Entity\Historique;
use App\Entity\Projet;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\LifecycleEventArgs;
use Doctrine\ORM\Events;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Core\Security;

class ProjetSubscriber implements EventSubscriber
{
    private $entityManager;
    private $security;

    public function __construct(EntityManagerInterface $entityManager, Security $security)
    {
        $this->entityManager = $entityManager;
        $this->security = $security;
    }

    public function getSubscribedEvents()
    {
        return [
            Events::prePersist,
            Events::preUpdate,
            Events::preRemove,
        ];
    }

    public function prePersist(LifecycleEventArgs $args)
    {
        $entity = $args->getEntity();

        if ($entity instanceof Projet) {
            $this->createHistorique($entity, 'Ajout');
        }
    }

    public function preUpdate(LifecycleEventArgs $args)
    {
        $entity = $args->getEntity();

        if ($entity instanceof Projet) {
            $this->createHistorique($entity, 'Modification');
        }
    }

    public function preRemove(LifecycleEventArgs $args)
    {
        $entity = $args->getEntity();

        if ($entity instanceof Projet) {
            $this->createHistorique($entity, 'Suppression');
        }
    }

    private function createHistorique(Projet $projet, string $action)
    {
        $historique = new Historique();
        $historique->setProjet($projet);
        $historique->setAction($action);
        $historique->setDateAction(new \DateTime());
        
        $user = $this->security->getUser();
        $historique->setUtilisateur($user ? $user->getUsername() : 'Système');

        $this->entityManager->persist($historique);
        $this->entityManager->flush();
    }
}
