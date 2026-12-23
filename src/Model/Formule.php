<?php

declare(strict_types=1);

namespace App\Model;

use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Formule
{
    private ?int $id = null;

    private ?string $nom = null;

    private ?string $description = null;

    private ?int $prix = null;

    private ?int $dureeJours = null;

    private ?int $essaiJours = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPrix(): ?int
    {
        return $this->prix;
    }

    public function getDureeJours(): ?int
    {
        return $this->dureeJours;
    }

    public function getEssaiJours(): ?int
    {
        return $this->essaiJours;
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

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setPrix(int $prix): self
    {
        $this->prix = $prix;
        return $this;
    }

    public function setDureeJours(int $dureeJours): self
    {
        $this->dureeJours = $dureeJours;
        return $this;
    }

    public function setEssaiJours(int $essaiJours): self
    {
        $this->essaiJours = $essaiJours;
        return $this;
    }
}
