<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<User>
 */
final class UserRepository extends AbstractRepository
{
    /**
     * @return class-string<User>
     */
    protected function model(): string
    {
        return User::class;
    }
}
