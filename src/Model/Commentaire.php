<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Commentaire
{
    private ?int $id = null;

    private ?Utilisateur $utilisateur = null;

    private ?Video $video = null;

    private ?string $commentaire = null;

    /**
     * Renseignée par la base de données à la publication
     */
    private DateTimeImmutable $dateCommentaire;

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

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function getDateCommentaire(): ?DateTimeImmutable
    {
        return $this->dateCommentaire ?? null;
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

    public function setCommentaire(string $commentaire): self
    {
        $this->commentaire = $commentaire;
        return $this;
    }

    public function setDateCommentaire(DateTimeImmutable $dateCommentaire): self
    {
        $this->dateCommentaire = $dateCommentaire;
        return $this;
    }
}
