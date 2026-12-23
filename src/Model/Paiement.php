<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Paiement
{
    private ?int $id = null;

    private ?string $reference = null;

    private ?string $statut = null;

    private ?int $montant = null;

    private ?string $devise = null;

    /**
     * Renseignée par la base de données au paiement
     */
    private DateTimeImmutable $datePaiement;

    private ?string $payerEmail = null;

    private ?Utilisateur $utilisateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function getMontant(): ?int
    {
        return $this->montant;
    }

    public function getDevise(): ?string
    {
        return $this->devise;
    }

    public function getDatePaiement(): ?DateTimeImmutable
    {
        return $this->datePaiement ?? null;
    }

    public function getPayerEmail(): ?string
    {
        return $this->payerEmail;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setReference(string $reference): self
    {
        $this->reference = $reference;
        return $this;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function setMontant(int $montant): self
    {
        $this->montant = $montant;
        return $this;
    }

    public function setDevise(string $devise): self
    {
        $this->devise = $devise;
        return $this;
    }

    public function setDatePaiement(DateTimeImmutable $datePaiement): self
    {
        $this->datePaiement = $datePaiement;
        return $this;
    }

    public function setPayerEmail(string $payerEmail): self
    {
        $this->payerEmail = $payerEmail;
        return $this;
    }

    public function setUtilisateur(Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }
}
