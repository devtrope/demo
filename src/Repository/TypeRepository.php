<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Type;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Type>
 */
final class TypeRepository extends AbstractRepository
{
    /**
     * @return class-string<Type>
     */
    protected function model(): string
    {
        return Type::class;
    }
}
