<?php

namespace App\Entity;

use App\Repository\TypeRessourceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeRessourceRepository::class)]
class TypeRessource
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Libelle_type = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelleType(): ?string
    {
        return $this->Libelle_type;
    }

    public function setLibelleType(string $Libelle_type): static
    {
        $this->Libelle_type = $Libelle_type;

        return $this;
    }
}
