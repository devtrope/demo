<?php

declare(strict_types=1);

namespace App\Model;

final class User
{
    private ?int $id = null;
    private ?string $name = null;
    private ?string $first_name = null;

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
        return $this->first_name;
    }

    public function setId(int $id): User
    {
        $this->id = $id;
        return $this;
    }

    public function setName(string $name): User
    {
        $this->name = $name;
        return $this;
    }

    public function setFirstName(string $first_name): User
    {
        $this->first_name = $first_name;
        return $this;
    }
}
