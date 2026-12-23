<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Achat;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Achat>
 */
final class AchatRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Achat>
     */
    protected function model(): string
    {
        return Achat::class;
    }

    public function exists(int $userId, int $videoId): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM achats WHERE utilisateur_id = :utilisateur_id AND video_id = :video_id',
            ['utilisateur_id' => $userId, 'video_id' => $videoId]
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forUser(int $userId): array
    {
        return $this->fetchRows(
            'SELECT a.id, a.date_achat, v.id AS video_id, v.titre, v.miniature, v.prix, v.gratuite
             FROM achats a
             INNER JOIN videos v ON v.id = a.video_id
             WHERE a.utilisateur_id = :utilisateur_id
             ORDER BY a.date_achat DESC',
            ['utilisateur_id' => $userId]
        );
    }
}
