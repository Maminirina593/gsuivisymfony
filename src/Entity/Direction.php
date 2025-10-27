<?php
namespace App\Entity;

use App\Repository\DirectionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DirectionRepository::class)]
class Direction
{
    // Définition de l'ID de l'entité
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    // Définition de la propriété nomDirection
    #[ORM\Column(type: 'string', length: 100)]
    private ?string $nomDirection = null;

    // Définition de la propriété typeDirection
    #[ORM\Column(type: 'string', length: 10)]
    private string $typeDirection;

    // Définition de la relation OneToMany avec l'entité Tache
    #[ORM\OneToMany(mappedBy: 'direction', targetEntity: Tache::class)]
    private Collection $taches;

    // Constructeur initialisant la collection de tâches
    public function __construct()
    {
        $this->taches = new ArrayCollection();
    }

    // Getter et Setter pour l'ID
    public function getId(): ?int
    {
        return $this->id;
    }

    // Getter et Setter pour la propriété nomDirection
    public function getNomDirection(): ?string
    {
        return $this->nomDirection;
    }

    public function setNomDirection(string $nomDirection): self
    {
        $this->nomDirection = $nomDirection;
        return $this;
    }

    // Getter et Setter pour la propriété typeDirection
    public function getTypeDirection(): string
    {
        return $this->typeDirection;
    }

    public function setTypeDirection(string $typeDirection): self
    {
        $this->typeDirection = $typeDirection;
        return $this;
    }

    // Getter pour la collection de tâches
    public function getTaches(): Collection
    {
        return $this->taches;
    }

    // Ajout d'une tâche à la collection de tâches
    public function addTache(Tache $tache): self
    {
        if (!$this->taches->contains($tache)) {
            $this->taches[] = $tache;
            $tache->setDirection($this);
        }
        return $this;
    }

    // Suppression d'une tâche de la collection de tâches
    public function removeTache(Tache $tache): self
    {
        if ($this->taches->removeElement($tache)) {
            // Si la tâche appartient toujours à cette direction, on dissocie la tâche
            if ($tache->getDirection() === $this) {
                $tache->setDirection(null);
            }
        }
        return $this;
    }

    // Méthode __toString pour retourner le nom de la direction
    public function __toString(): string
    {
        return $this->nomDirection;
    }
}
