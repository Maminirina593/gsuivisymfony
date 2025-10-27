<?php

namespace App\Entity;

use App\Repository\ComplexiteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ComplexiteRepository::class)]
class Complexite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: "DegreC", length: 100)]
    private ?string $DegreC = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDegreC(): ?string
    {
        return $this->DegreC;
    }

    public function setDegreC(string $DegreC): static
    {
        $this->DegreC = $DegreC;

        return $this;
    }
}
