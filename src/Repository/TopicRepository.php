<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Topic;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Topic>
 */
final class TopicRepository extends AbstractRepository
{
    /**
     * @return class-string<Topic>
     */
    protected function model(): string
    {
        return Topic::class;
    }
}
