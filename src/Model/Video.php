<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Video
{
    private ?int $id = null;

    private ?string $titre = null;

    private ?string $description = null;

    private ?Theme $theme = null;

    /**
     * Renseignée par la base de données à l'ajout de la vidéo
     */
    private DateTimeImmutable $dateAjout;

    private ?bool $gratuite = null;

    private ?string $lien = null;

    private ?string $miniature = null;

    private ?int $prix = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getTheme(): ?Theme
    {
        return $this->theme;
    }

    public function getDateAjout(): ?DateTimeImmutable
    {
        return $this->dateAjout ?? null;
    }

    public function getGratuite(): ?bool
    {
        return $this->gratuite;
    }

    public function getLien(): ?string
    {
        return $this->lien;
    }

    public function getMiniature(): ?string
    {
        return $this->miniature;
    }

    public function getPrix(): ?int
    {
        return $this->prix;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setTitre(string $titre): self
    {
        $this->titre = $titre;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setTheme(Theme $theme): self
    {
        $this->theme = $theme;
        return $this;
    }

    public function setDateAjout(DateTimeImmutable $dateAjout): self
    {
        $this->dateAjout = $dateAjout;
        return $this;
    }

    public function setGratuite(bool $gratuite): self
    {
        $this->gratuite = $gratuite;
        return $this;
    }

    public function setLien(string $lien): self
    {
        $this->lien = $lien;
        return $this;
    }

    public function setMiniature(string $miniature): self
    {
        $this->miniature = $miniature;
        return $this;
    }

    public function setPrix(int $prix): self
    {
        $this->prix = $prix;
        return $this;
    }
}
