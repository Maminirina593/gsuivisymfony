<?php

namespace App\Entity;

use App\Repository\StatutRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StatutRepository::class)]
class Statut
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(name: "libelleS", type: "string", length: 100, unique: true)]
    #[Assert\NotBlank(message: "Le libellé du statut est obligatoire.")]
    #[Assert\Length(max: 100, maxMessage: "Le libellé du statut ne doit pas dépasser 100 caractères.")]
    private ?string $libelleS = null;

    #[ORM\OneToMany(mappedBy: "statut", targetEntity: Projet::class, cascade: ["persist", "remove"])]
    private Collection $projets;

    #[ORM\OneToMany(mappedBy: "statut", targetEntity: Tache::class, cascade: ["persist", "remove"])]
    private Collection $taches;

    public function __construct()
    {
        $this->projets = new ArrayCollection();
        $this->taches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelleS(): ?string
    {
        return $this->libelleS;
    }

    public function setLibelleS(string $libelleS): self
    {
        $this->libelleS = $libelleS;
        return $this;
    }

    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function addProjet(Projet $projet): self
    {
        if (!$this->projets->contains($projet)) {
            $this->projets->add($projet);
            $projet->setStatut($this);
        }
        return $this;
    }

    public function removeProjet(Projet $projet): self
    {
        if ($this->projets->removeElement($projet)) {
            if ($projet->getStatut() === $this) {
                $projet->setStatut(null);
            }
        }
        return $this;
    }

    public function getTaches(): Collection
    {
        return $this->taches;
    }

    public function addTache(Tache $tache): self
    {
        if (!$this->taches->contains($tache)) {
            $this->taches->add($tache);
            $tache->setStatut($this);
        }
        return $this;
    }

    public function removeTache(Tache $tache): self
    {
        if ($this->taches->removeElement($tache)) {
            if ($tache->getStatut() === $this) {
                $tache->setStatut(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->libelleS;
    }
}