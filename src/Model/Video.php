<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Video
{
    private ?int $id = null;

    private ?string $title = null;

    private ?string $description = null;

    private ?Topic $topic = null;

    /**
     * Renseignée par la base de données à l'ajout de la vidéo
     */
    private DateTimeImmutable $createdAt;

    private ?bool $free = null;

    private ?string $link = null;

    private ?string $thumbnail = null;

    private ?int $price = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getTopic(): ?Topic
    {
        return $this->topic;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt ?? null;
    }

    public function getFree(): ?bool
    {
        return $this->free;
    }

    public function getLink(): ?string
    {
        return $this->link;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setTopic(Topic $topic): self
    {
        $this->topic = $topic;
        return $this;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function setFree(bool $free): self
    {
        $this->free = $free;
        return $this;
    }

    public function setLink(string $link): self
    {
        $this->link = $link;
        return $this;
    }

    public function setThumbnail(string $thumbnail): self
    {
        $this->thumbnail = $thumbnail;
        return $this;
    }

    public function setPrice(int $price): self
    {
        $this->price = $price;
        return $this;
    }
}
