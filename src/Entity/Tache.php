<?php

namespace App\Entity;

use App\Enum\ExecutionType;
use App\Repository\TacheRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TacheRepository::class)]
class Tache
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255)]
    #[Assert\NotBlank(message: "Le nom de la tâche est obligatoire.")]
    private ?string $nomT = null;

    #[ORM\Column(type: "integer", nullable: true)]
    #[Assert\GreaterThanOrEqual(value: 1, message: "La durée doit être au moins de 1 jour.")]
    private ?int $duree = null;

    #[ORM\Column(type: "date", nullable: true)]
    #[Assert\Type(type: \DateTimeInterface::class, message: "Veuillez fournir une date valide.")]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: "date", nullable: true)]
    #[Assert\Type(type: \DateTimeInterface::class, message: "Veuillez fournir une date valide.")]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(type: "integer", nullable: true)]
    #[Assert\Range(min: 0, max: 100, notInRangeMessage: "L'avancement doit être entre 0% et 100%.")]
    private ?int $avancement = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    #[Assert\Choice(choices: ["faible", "moyenne", "élevée"], message: "Valeur non valide pour la complexité.")]
    private ?string $complexite = null;

    #[ORM\Column(type: "string", length: 255)]
    #[Assert\NotBlank(message: "Le type d'exécution est obligatoire.")]
    #[Assert\Choice(callback: 'App\\Enum\\ExecutionType::values', message: "Type d'exécution invalide.")]
    private ?string $execution = null;


    #[ORM\ManyToOne(targetEntity: Projet::class, inversedBy: "taches")]
    #[ORM\JoinColumn(name: "projet_id", referencedColumnName: "id", nullable: true)]
    private ?Projet $projet = null;

    #[ORM\ManyToOne(targetEntity: Direction::class, inversedBy: "taches")]
    #[ORM\JoinColumn(name: "direction_id", referencedColumnName: "id", nullable: true)]
    private ?Direction $direction = null;

    #[ORM\ManyToOne(targetEntity: Statut::class, inversedBy: "taches")]
    #[ORM\JoinColumn(name: "statut_id", referencedColumnName: "id", nullable: true)]
    private ?Statut $statut = null;

    #[ORM\ManyToOne(targetEntity: Equipe::class, inversedBy: "taches")]
    #[ORM\JoinColumn(name: "equipe_id", referencedColumnName: "id", nullable: true)]
    private ?Equipe $equipe = null;

    #[ORM\ManyToMany(targetEntity: Individu::class, inversedBy: "taches")]
    #[ORM\JoinTable(name: "individu_tache")]
    private Collection $individus;

    public function __construct()
    {
        $this->individus = new ArrayCollection();
        $this->execution = ExecutionType::EQUIPE->value; // Valeur par défaut
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomT(): ?string
    {
        return $this->nomT;
    }

    public function setNomT(?string $nomT): self
    {
        $this->nomT = $nomT;
        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(?int $duree): self
    {
        $this->duree = $duree;
        return $this;
    }

    public function getDateDebut(): ?\DateTimeInterface
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?\DateTimeInterface $dateDebut): self
    {
        $this->dateDebut = $dateDebut;
        return $this;
    }

    public function getDateFin(): ?\DateTimeInterface
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeInterface $dateFin): self
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getAvancement(): ?int
    {
        return $this->avancement;
    }

    public function setAvancement(?int $avancement): self
    {
        $this->avancement = $avancement;
        return $this;
    }

    public function getComplexite(): ?string
    {
        return $this->complexite;
    }

    public function setComplexite(?string $complexite): self
    {
        $this->complexite = $complexite;
        return $this;
    }

    public function getExecution(): ExecutionType
    {
        return ExecutionType::from($this->execution);
    }

    public function setExecution(ExecutionType $execution): self
    {
        $this->execution = $execution->value;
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

    public function getDirection(): ?Direction
    {
        return $this->direction;
    }

    public function setDirection(?Direction $direction): self
    {
        $this->direction = $direction;
        return $this;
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

    public function getEquipe(): ?Equipe
    {
        return $this->equipe;
    }

    public function setEquipe(?Equipe $equipe): self
    {
        $this->equipe = $equipe;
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
        }
        return $this;
    }

    public function removeIndividu(Individu $individu): self
    {
        $this->individus->removeElement($individu);
        return $this;
    }

    #[Assert\Callback]
    public function isDateFinValide(ExecutionContextInterface $context): void
    {
        if ($this->dateDebut && $this->dateFin && $this->dateFin < $this->dateDebut) {
            $context->buildViolation("La date de fin doit être postérieure ou égale à la date de début.")
                ->atPath('dateFin')
                ->addViolation();
        }
    }
}
