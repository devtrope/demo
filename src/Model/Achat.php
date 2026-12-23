<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Achat
{
    private ?int $id = null;

    private ?Utilisateur $utilisateur = null;

    private ?Video $video = null;

    /**
     * Renseignée par la base de données à l'achat
     */
    private DateTimeImmutable $dateAchat;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function getDateAchat(): ?DateTimeImmutable
    {
        return $this->dateAchat ?? null;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setUtilisateur(Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    public function setVideo(Video $video): self
    {
        $this->video = $video;
        return $this;
    }

    public function setDateAchat(DateTimeImmutable $dateAchat): self
    {
        $this->dateAchat = $dateAchat;
        return $this;
    }
}
