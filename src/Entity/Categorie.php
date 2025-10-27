<?php

namespace App\Entity;

use App\Repository\CategorieRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: CategorieRepository::class)]
class Categorie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'libelleC', length: 100)]
    private ?string $libelleC = null; // Utilisez le camelCase

    #[ORM\OneToMany(mappedBy: 'categorie', targetEntity: Projet::class)]
    private Collection $projets;

    public function __construct()
    {
        $this->projets = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelleC(): ?string
    {
        return $this->libelleC; // Utilisez le camelCase
    }

    public function setLibelleC(string $libelleC): self // Utilisez le camelCase
    {
        $this->libelleC = $libelleC;
        return $this;
    }

    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function __toString(): string
    {
        return $this->libelleC; // Retourne le libellé de la catégorie comme chaîne
    }
}