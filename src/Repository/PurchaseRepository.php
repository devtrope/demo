<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Purchase;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Purchase>
 */
final class PurchaseRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Purchase>
     */
    protected function model(): string
    {
        return Purchase::class;
    }

    public function exists(int $userId, int $videoId): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM purchases WHERE user_id = :user_id AND video_id = :video_id',
            ['user_id' => $userId, 'video_id' => $videoId]
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forUser(int $userId): array
    {
        return $this->fetchRows(
            'SELECT p.id, p.created_at, v.id AS video_id, v.title, v.thumbnail, v.price, v.free
             FROM purchases p
             INNER JOIN videos v ON v.id = p.video_id
             WHERE p.user_id = :user_id
             ORDER BY p.created_at DESC',
            ['user_id' => $userId]
        );
    }
}
