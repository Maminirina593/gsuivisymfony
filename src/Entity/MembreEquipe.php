<?php

namespace App\Entity;

use App\Repository\MembreEquipeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MembreEquipeRepository::class)]
class MembreEquipe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255)]
    #[Assert\NotBlank(message: "Le nom est obligatoire.")]
    #[Assert\Length(max: 255, maxMessage: "Le nom ne doit pas dépasser 255 caractères.")]
    private ?string $nom = null;

    #[ORM\Column(type: "string", length: 255)]
    #[Assert\NotBlank(message: "Le prénom est obligatoire.")]
    #[Assert\Length(max: 255, maxMessage: "Le prénom ne doit pas dépasser 255 caractères.")]
    private ?string $prenom = null;

    #[ORM\ManyToOne(targetEntity: Equipe::class, inversedBy: "membres")]
    #[ORM\JoinColumn(name: "equipe_id", referencedColumnName: "id", nullable: false)]
    private ?Equipe $equipe = null;

    #[ORM\ManyToOne(targetEntity: Fonction::class)]
    #[ORM\JoinColumn(name: "fonction_id", referencedColumnName: "id", nullable: false)]
    private ?Fonction $fonction = null;

    // Getters et Setters

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getEquipe(): ?Equipe
    {
        return $this->equipe;
    }

    public function setEquipe(?Equipe $equipe): self
    {
        $this->equipe = $equipe;
        return $this;
    }

    public function getFonction(): ?Fonction
    {
        return $this->fonction;
    }

    public function setFonction(?Fonction $fonction): self
    {
        $this->fonction = $fonction;
        return $this;
    }

    // Facilite l'affichage de l'objet dans les formulaires ou les logs
    public function __toString(): string
    {
        return $this->nom . ' ' . $this->prenom;
    }

    // Nouvelle méthode pour accéder à l'attribut "nomEquipe" de l'entité "Equipe"
    public function getNomEquipe(): ?string
    {
        return $this->equipe ? $this->equipe->getNomEquipe() : null;
    }
}
