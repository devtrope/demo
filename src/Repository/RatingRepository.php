<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Rating;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Rating>
 */
final class RatingRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Rating>
     */
    protected function model(): string
    {
        return Rating::class;
    }

    public function noteForUser(int $videoId, int $userId): ?int
    {
        $note = $this->fetchValue(
            'SELECT rate FROM ratings WHERE video_id = :video_id AND user_id = :user_id',
            ['video_id' => $videoId, 'user_id' => $userId]
        );
        return is_numeric($note) ? (int) $note : null;
    }

    /**
     * @return array{average: float, number_ratings: int}
     */
    public function statistics(int $videoId): array
    {
        $row = $this->fetchRow(
            'SELECT COALESCE(AVG(rate), 0) AS average, COUNT(*) AS number_ratings FROM ratings WHERE video_id = :video_id',
            ['video_id' => $videoId]
        );
        return [
            'average' => isset($row['average']) && is_numeric($row['average']) ? (float) $row['average'] : 0.0,
            'number_ratings' => isset($row['number_ratings']) && is_numeric($row['number_ratings']) ? (int) $row['number_ratings'] : 0,
        ];
    }

    /**
     * Crée ou met à jour la note de l'utilisateur sur la vidéo
     */
    public function saveNote(int $videoId, int $userId, int $rate): void
    {
        $this->executeStatement(
            'INSERT INTO ratings (video_id, user_id, rate) VALUES (:video_id, :user_id, :rate)
             ON DUPLICATE KEY UPDATE rate = VALUES(rate)',
            ['video_id' => $videoId, 'user_id' => $userId, 'rate' => $rate]
        );
    }

    public function deleteNote(int $videoId, int $userId): void
    {
        $this->executeStatement(
            'DELETE FROM ratings WHERE video_id = :video_id AND user_id = :utilisateur_id',
            ['video_id' => $videoId, 'user_id' => $userId]
        );
    }
}
