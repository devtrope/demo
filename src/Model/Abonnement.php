<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Abonnement
{
    private ?int $id = null;

    private ?Formule $formule = null;

    private ?Utilisateur $utilisateur = null;

    /**
     * Renseignée par la base de données à la souscription
     */
    private DateTimeImmutable $dateSouscription;

    private ?bool $actif = null;

    private ?bool $estEssai = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFormule(): ?Formule
    {
        return $this->formule;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function getDateSouscription(): ?DateTimeImmutable
    {
        return $this->dateSouscription ?? null;
    }

    public function getActif(): ?bool
    {
        return $this->actif;
    }

    public function getEstEssai(): ?bool
    {
        return $this->estEssai;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setFormule(Formule $formule): self
    {
        $this->formule = $formule;
        return $this;
    }

    public function setUtilisateur(Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    public function setDateSouscription(DateTimeImmutable $dateSouscription): self
    {
        $this->dateSouscription = $dateSouscription;
        return $this;
    }

    public function setActif(bool $actif): self
    {
        $this->actif = $actif;
        return $this;
    }

    public function setEstEssai(bool $estEssai): self
    {
        $this->estEssai = $estEssai;
        return $this;
    }
}
