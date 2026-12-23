<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Theme;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Theme>
 */
final class ThemeRepository extends AbstractRepository
{
    /**
     * @return class-string<Theme>
     */
    protected function model(): string
    {
        return Theme::class;
    }
}
