<?php
namespace App\Entity;

class IndividuSearch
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