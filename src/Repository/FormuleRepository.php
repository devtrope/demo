<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Formule;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Formule>
 */
final class FormuleRepository extends AbstractRepository
{
    /**
     * @return class-string<Formule>
     */
    protected function model(): string
    {
        return Formule::class;
    }
}
