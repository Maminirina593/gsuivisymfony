<?php

namespace App\Entity;

use App\Repository\ProjetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use App\Entity\Historique;

#[ORM\Entity(repositoryClass: ProjetRepository::class)]
class Projet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: "id", type: "integer")]
    private ?int $id = null;

    #[ORM\Column(name: "nomP", type: "string", length: 255)]
    #[Assert\NotBlank(message: "Le nom du projet ne peut pas être vide.")]
    #[Assert\Length(max: 255, maxMessage: "Le nom du projet ne peut pas dépasser 255 caractères.")]
    private ?string $nomP = null;

    #[ORM\Column(name: "description", type: "text", nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: "duree", type: "integer")]
    #[Assert\Positive(message: "La durée du projet doit être un nombre positif.")]
    private int $duree = 0;

    #[ORM\Column(name: "dateDebut", type: "datetime")]
    #[Assert\NotNull(message: "La date de début est obligatoire.")]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(name: "dateFin", type: "datetime")]
    #[Assert\NotNull(message: "La date de fin est obligatoire.")]
    #[Assert\GreaterThan(propertyPath: "dateDebut", message: "La date de fin doit être postérieure à la date de début.")]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(name: "avancement", type: "float", nullable: true)]
    #[Assert\Range(min: 0, max: 100, notInRangeMessage: "L'avancement doit être entre 0 et 100.")]
    private ?float $avancement = 0;

    #[ORM\ManyToOne(targetEntity: Categorie::class)]
    #[ORM\JoinColumn(name: "categorie_id", referencedColumnName: "id", nullable: false)]
    private ?Categorie $categorie = null;

    #[ORM\OneToMany(mappedBy: "projet", targetEntity: Tache::class, cascade: ["persist", "remove"], orphanRemoval: true)]
    private Collection $taches;

    #[ORM\ManyToOne(targetEntity: Statut::class, inversedBy: "projets")]
    #[ORM\JoinColumn(name: "statut_id", referencedColumnName: "id", nullable: false)]
    private ?Statut $statut = null;

    #[ORM\OneToMany(mappedBy: "projet", targetEntity: Historique::class, cascade: ["persist", "remove"])]
    private Collection $historiques;

    public function __construct()
    {
        $this->taches = new ArrayCollection();
        $this->historiques = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomP(): ?string
    {
        return $this->nomP;
    }

    public function setNomP(string $nomP): self
    {
        $this->nomP = $nomP;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getDuree(): int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): self
    {
        $this->duree = $duree;
        return $this;
    }

    private function updateDuree(): void
    {
        if ($this->dateDebut && $this->dateFin) {
            $this->duree = $this->dateDebut->diff($this->dateFin)->days;
        }
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?\DateTimeInterface $dateDebut): self
    {
        if ($dateDebut !== null) {
            $dateDebut = \DateTime::createFromFormat('Y-m-d', $dateDebut->format('Y-m-d'));
        }
        $this->dateDebut = $dateDebut;
        $this->updateDuree();
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeInterface $dateFin): self
    {
        if ($dateFin !== null) {
            $dateFin = \DateTime::createFromFormat('Y-m-d', $dateFin->format('Y-m-d'));
        }
        $this->dateFin = $dateFin;
        $this->updateDuree();
        return $this;
    }

    public function getDateDebutFormatted(): ?string
    {
        return $this->dateDebut ? $this->dateDebut->format('d/m/Y') : null;
    }

    public function getDateFinFormatted(): ?string
    {
        return $this->dateFin ? $this->dateFin->format('d/m/Y') : null;
    }

    public function getAvancement(): ?float
    {
        return $this->avancement;
    }

    public function setAvancement(float $avancement): self
    {
        $this->avancement = max(0, min(100, $avancement));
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
            $tache->setProjet($this);
        }
        return $this;
    }

    public function removeTache(Tache $tache): self
    {
        if ($this->taches->removeElement($tache)) {
            if ($tache->getProjet() === $this) {
                $tache->setProjet(null);
            }
        }
        return $this;
    }

    public function calculerAvancement(): float
    {
        if ($this->taches->isEmpty()) {
            return 0;
        }
        $totalAvancement = array_sum(array_map(fn($tache) => $tache->getAvancement(), $this->taches->toArray()));
        $this->avancement = round($totalAvancement / $this->taches->count(), 2);
        return $this->avancement;
    }

    public function getStatut(): ?Statut
    {
        return $this->statut;
    }

    public function setStatut(?Statut $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): self
    {
        $this->categorie = $categorie;
        return $this;
    }

    /**
     * @return Collection<int, Historique>
     */
    public function getHistoriques(): Collection
    {
        return $this->historiques;
    }

    public function addHistorique(Historique $historique): self
    {
        if (!$this->historiques->contains($historique)) {
            $this->historiques[] = $historique;
            $historique->setProjet($this);
        }

        return $this;
    }

    public function removeHistorique(Historique $historique): self
    {
        if ($this->historiques->removeElement($historique)) {
            if ($historique->getProjet() === $this) {
                $historique->setProjet(null);
            }
        }

        return $this;
    }
}
