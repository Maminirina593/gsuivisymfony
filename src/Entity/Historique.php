<?php
namespace App\Entity;

use App\Repository\HistoriqueRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: HistoriqueRepository::class)]
class Historique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[Assert\Choice(choices: ["ajout", "modification", "suppression"], message: "L'action doit être 'ajout', 'modification' ou 'suppression'.")]
    #[ORM\Column(type: "string", length: 255)]
    private ?string $action = null;

    #[ORM\Column(type: "datetime_immutable")]
    private ?\DateTimeImmutable $dateAction = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Projet::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private ?Projet $projet = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(string $action): self
    {
        $this->action = $action;
        return $this;
    }

    public function getDateAction(): ?\DateTimeImmutable
    {
        return $this->dateAction;
    }

    public function setDateAction(\DateTimeImmutable $dateAction): self
    {
        $this->dateAction = $dateAction;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): self
    {
        $this->projet = $projet;
        return $this;
    }

    public function __toString(): string
    {
        return sprintf("[%s] %s par %s sur '%s'",
            $this->dateAction?->format('d/m/Y H:i'),
            $this->action,
            $this->user?->getUserIdentifier(),
            $this->projet?->getNomP()
        );
    }
}
