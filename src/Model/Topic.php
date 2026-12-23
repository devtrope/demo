<?php

declare(strict_types=1);

namespace App\Model;

use Ludens\ORM\Attribute\Entity;

#[Entity]
final class Topic
{
    private ?int $id = null;

    private ?string $name = null;

    private ?string $color = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getColor(): ?string
    {
        return $this->color;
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

    public function setColor(string $color): self
    {
        $this->color = $color;
        return $this;
    }
}
