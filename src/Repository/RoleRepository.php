<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Role;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Role>
 */
final class RoleRepository extends AbstractRepository
{
    /**
     * @return class-string<Role>
     */
    protected function model(): string
    {
        return Role::class;
    }
}
