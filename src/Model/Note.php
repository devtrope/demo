<?php

declare(strict_types=1);

namespace App\Model;

use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Note
{
    private ?int $id = null;

    private ?Video $video = null;

    private ?Utilisateur $utilisateur = null;

    private ?int $note = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function getNote(): ?int
    {
        return $this->note;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setVideo(Video $video): self
    {
        $this->video = $video;
        return $this;
    }

    public function setUtilisateur(Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }

    public function setNote(int $note): self
    {
        $this->note = $note;
        return $this;
    }
}
