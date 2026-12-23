<?php

declare(strict_types=1);

namespace App\Model;

use App\Repository\RoleRepository;
use Ludens\ORM\Attribute\Entity;

#[Entity(repository: RoleRepository::class)]
final class Role
{
    /**
     * @var int|null $id
     */
    private ?int $id = null;

    /**
     * @var string|null $name
     */
    private ?string $name = null;

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param int $id
     * @return Role
     */
    public function setId(int $id): Role
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @param string $name
     * @return Role
     */
    public function setName(string $name): Role
    {
        $this->name = $name;
        return $this;
    }
}
