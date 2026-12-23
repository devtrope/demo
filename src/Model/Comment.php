<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Comment
{
    private ?int $id = null;

    private ?User $user = null;

    private ?Video $video = null;

    private ?string $comment = null;

    /**
     * Renseignée par la base de données à la publication
     */
    private DateTimeImmutable $createdAt;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getVideo(): ?Video
    {
        return $this->video;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt ?? null;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function setVideo(Video $video): self
    {
        $this->video = $video;
        return $this;
    }

    public function setComment(string $comment): self
    {
        $this->comment = $comment;
        return $this;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
