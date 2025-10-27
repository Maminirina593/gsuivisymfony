<?php

namespace App\Entity;

class MembreEquipeSearch
{
    private ?string $searchTerm = null;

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
