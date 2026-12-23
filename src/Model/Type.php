<?php

declare(strict_types=1);

namespace App\Model;

use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Type
{
    private ?int $id = null;

    private ?string $name = null;

    private ?string $description = null;

    private ?int $price = null;

    private ?int $duration = null;

    private ?int $trial = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function getTrial(): ?int
    {
        return $this->trial;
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

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setPrice(int $price): self
    {
        $this->price = $price;
        return $this;
    }

    public function setDuration(int $duration): self
    {
        $this->duration = $duration;
        return $this;
    }

    public function setTrial(int $trial): self
    {
        $this->trial = $trial;
        return $this;
    }
}
