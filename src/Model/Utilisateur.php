<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;
use Ludens\ORM\Attribute\Hidden;

#[Entity]
final class Utilisateur
{
    private ?int $id = null;

    private ?string $nom = null;

    private ?string $prenom = null;

    private ?string $pseudo = null;

    /**
     * Renseignée par la base de données à la création du compte
     */
    private DateTimeImmutable $dateCreation;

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

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function getPseudo(): ?string
    {
        return $this->pseudo;
    }

    public function getDateCreation(): ?DateTimeImmutable
    {
        return $this->dateCreation ?? null;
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

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function setPseudo(string $pseudo): self
    {
        $this->pseudo = $pseudo;
        return $this;
    }

    public function setDateCreation(DateTimeImmutable $dateCreation): self
    {
        $this->dateCreation = $dateCreation;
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
