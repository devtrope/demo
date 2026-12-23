<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;
use Ludens\ORM\Attribute\Hidden;

#[Entity]
final class User
{
    private ?int $id = null;

    private ?string $name = null;

    private ?string $firstName = null;

    private ?string $username = null;

    /**
     * Renseignée par la base de données à la création du compte
     */
    private DateTimeImmutable $createdAt;

    private ?string $mail = null;

    private ?string $pic = null;

    #[Hidden]
    private ?string $pass = null;

    private ?string $confirmKey = null;

    private ?bool $confirm = null;

    private ?string $resetKey = null;

    private DateTimeImmutable $resetExpires;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt ?? null;
    }

    public function getMail(): ?string
    {
        return $this->mail;
    }

    public function getPic(): ?string
    {
        return $this->pic;
    }

    public function getPass(): ?string
    {
        return $this->pass;
    }

    public function getConfirmKey(): ?string
    {
        return $this->confirmKey;
    }

    public function getConfirm(): ?bool
    {
        return $this->confirm;
    }

    public function getResetKey(): ?string
    {
        return $this->resetKey;
    }

    public function getResetExpires(): ?DateTimeImmutable
    {
        return $this->resetExpires ?? null;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;
        return $this;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function setMail(string $mail): self
    {
        $this->mail = $mail;
        return $this;
    }

    public function setPic(?string $pic): self
    {
        $this->pic = $pic;
        return $this;
    }

    public function setPass(string $pass): self
    {
        $this->pass = $pass;
        return $this;
    }

    public function setConfirmKey(?string $confirmKey): self
    {
        $this->confirmKey = $confirmKey;
        return $this;
    }

    public function setConfirm(bool $confirm): self
    {
        $this->confirm = $confirm;
        return $this;
    }

    public function setResetKey(?string $resetKey): self
    {
        $this->resetKey = $resetKey;
        return $this;
    }

    public function setResetExpires(?DateTimeImmutable $resetExpires): self
    {
        if (null !== $resetExpires) {
            $this->resetExpires = $resetExpires;
        }
        return $this;
    }
}
