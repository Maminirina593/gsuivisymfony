<?php
namespace App\Entity;

use App\Repository\PositionnementRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PositionnementRepository::class)]
class Positionnement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Tache::class, inversedBy: "positionnements")]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tache $tache = null;

    #[ORM\Column(name: "Progression", type: "float")]
    private ?float $progression = 0;

    #[ORM\Column(name: "DatePositionnement", type: "date")]
    private ?\DateTimeInterface $datePositionnement = null;

    #[ORM\Column(name: "Description", type: "text")]
    private ?string $description = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTache(): ?Tache
    {
        return $this->tache;
    }

    public function setTache(?Tache $tache): self
    {
        $this->tache = $tache;

        return $this;
    }

    public function getProgression(): ?float
    {
        return $this->progression;
    }

    public function setProgression(float $progression): self
    {
        $this->progression = $progression;

        return $this;
    }

    public function getDatePositionnement(): ?\DateTimeInterface
    {
        return $this->datePositionnement;
    }

    public function setDatePositionnement(\DateTimeInterface $datePositionnement): self
    {
        $this->datePositionnement = $datePositionnement;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }
}
