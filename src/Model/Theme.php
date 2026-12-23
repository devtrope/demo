<?php

declare(strict_types=1);

namespace App\Model;

use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Theme
{
    private ?int $id = null;

    private ?string $nom = null;

    private ?string $couleur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function setCouleur(string $couleur): self
    {
        $this->couleur = $couleur;
        return $this;
    }
}
