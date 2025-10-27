<?php

namespace App\Entity;

class ProjetSearch
{
    private ?\DateTimeInterface $dateDebutSearch = null;
    private ?\DateTimeInterface $dateFinSearch = null;
    private ?string $searchTerm = null;

    public function getDateDebutSearch(): ?\DateTimeInterface
    {
        return $this->dateDebutSearch;
    }

    public function setDateDebutSearch(?\DateTimeInterface $dateDebutSearch): self
    {
        $this->dateDebutSearch = $dateDebutSearch;
        return $this;
    }

    public function getDateFinSearch(): ?\DateTimeInterface
    {
        return $this->dateFinSearch;
    }

    public function setDateFinSearch(?\DateTimeInterface $dateFinSearch): self
    {
        $this->dateFinSearch = $dateFinSearch;
        return $this;
    }

    public function getSearchTerm(): ?string
    {
        return $this->searchTerm;
    }

    public function setSearchTerm(?string $searchTerm): self
    {
        $this->searchTerm = $searchTerm;
        return $this;
    }
}