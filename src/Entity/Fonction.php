<?php

namespace App\Entity;

use App\Repository\FonctionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: FonctionRepository::class)]
class Fonction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(name: 'nomF', type: "string", length: 100, unique: true)]
    #[Assert\NotBlank(message: "Le nom de la fonction est obligatoire.")]
    #[Assert\Length(max: 100, maxMessage: "Le nom de la fonction ne doit pas dépasser 100 caractères.")]
    private ?string $nomF = null;

    #[ORM\OneToMany(mappedBy: "fonction", targetEntity: MembreEquipe::class, cascade: ["persist", "remove"])]
    private Collection $membres;

    #[ORM\OneToMany(mappedBy: "fonction", targetEntity: Individu::class, cascade: ["persist", "remove"])]
    private Collection $individus;

    public function __construct()
    {
        $this->membres = new ArrayCollection();
        $this->individus = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomF(): ?string
    {
        return $this->nomF;
    }

    public function setNomF(string $nomF): self
    {
        $this->nomF = $nomF;
        return $this;
    }

    public function getMembres(): Collection
    {
        return $this->membres;
    }

    public function addMembre(MembreEquipe $membre): self
    {
        if (!$this->membres->contains($membre)) {
            $this->membres->add($membre);
            $membre->setFonction($this);
        }
        return $this;
    }

    public function removeMembre(MembreEquipe $membre): self
    {
        if ($this->membres->removeElement($membre)) {
            if ($membre->getFonction() === $this) {
                $membre->setFonction(null);
            }
        }
        return $this;
    }

    public function getIndividus(): Collection
    {
        return $this->individus;
    }

    public function addIndividu(Individu $individu): self
    {
        if (!$this->individus->contains($individu)) {
            $this->individus->add($individu);
            $individu->setFonction($this);
        }
        return $this;
    }

    public function removeIndividu(Individu $individu): self
    {
        if ($this->individus->removeElement($individu)) {
            if ($individu->getFonction() === $this) {
                $individu->setFonction(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->nomF;
    }
}