<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Payment
{
    private ?int $id = null;

    private ?string $reference = null;

    private ?string $status = null;

    private ?int $amount = null;

    private ?string $currency = null;

    /**
     * Renseignée par la base de données au paiement
     */
    private DateTimeImmutable $createdAt;

    private ?string $payerEmail = null;

    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt ?? null;
    }

    public function getPayerEmail(): ?string
    {
        return $this->payerEmail;
    }

    public function getUser(): ?User
    {
        return $this->user;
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

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function setAmount(int $amount): self
    {
        $this->amount = $amount;
        return $this;
    }

    public function setCurrency(string $currency): self
    {
        $this->currency = $currency;
        return $this;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function setPayerEmail(string $payerEmail): self
    {
        $this->payerEmail = $payerEmail;
        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }
}
