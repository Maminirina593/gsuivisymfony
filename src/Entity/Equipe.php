<?php

namespace App\Entity;

use App\Repository\EquipeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EquipeRepository::class)]
class Equipe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(name: "nom_equipe", type: "string", length: 255)]
    private ?string $nomEquipe = null;

    #[ORM\Column(name: "chef_equipe", type: "string", length: 255, nullable: true)]
    private ?string $chefEquipe = null;

    #[ORM\OneToMany(mappedBy: "equipe", targetEntity: MembreEquipe::class, cascade: ["persist", "remove"], orphanRemoval: true)]
    private Collection $membres;

    #[ORM\ManyToMany(targetEntity: Tache::class, inversedBy: "equipes")]
    #[ORM\JoinTable(name: "equipe_tache")]
    private Collection $taches;

    public function __construct()
    {
        $this->membres = new ArrayCollection();
        $this->taches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomEquipe(): ?string
    {
        return $this->nomEquipe;
    }

    public function setNomEquipe(string $nomEquipe): self
    {
        $this->nomEquipe = $nomEquipe;
        return $this;
    }

    public function getChefEquipe(): ?string
    {
        return $this->chefEquipe;
    }

    public function setChefEquipe(?string $chefEquipe): self
    {
        $this->chefEquipe = $chefEquipe;
        return $this;
    }

    public function getMembres(): Collection
    {
        return $this->membres;
    }

    public function addMembre(MembreEquipe $membre): self
    {
        if (!$this->membres->contains($membre)) {
            $this->membres[] = $membre;
            $membre->setEquipe($this);
        }
        return $this;
    }

    public function removeMembre(MembreEquipe $membre): self
    {
        if ($this->membres->removeElement($membre)) {
            if ($membre->getEquipe() === $this) {
                $membre->setEquipe(null);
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
            $this->taches[] = $tache;
            $tache->addEquipe($this);
        }
        return $this;
    }

    public function removeTache(Tache $tache): self
    {
        if ($this->taches->removeElement($tache)) {
            $tache->removeEquipe($this);
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->nomEquipe;
    }
}