<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Subscription
{
    private ?int $id = null;

    private ?Type $type = null;

    private ?User $user = null;

    /**
     * Renseignée par la base de données à la souscription
     */
    private DateTimeImmutable $createdAt;

    private ?bool $active = null;

    private ?bool $isTrial = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?Type
    {
        return $this->type;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt ?? null;
    }

    public function getActive(): ?bool
    {
        return $this->active;
    }

    public function getIsTrial(): ?bool
    {
        return $this->isTrial;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setType(Type $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function setActive(bool $active): self
    {
        $this->active = $active;
        return $this;
    }

    public function setIsTrial(bool $isTrial): self
    {
        $this->isTrial = $isTrial;
        return $this;
    }
}
