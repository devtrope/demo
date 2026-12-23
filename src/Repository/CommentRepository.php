<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Comment;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Comment>
 */
final class CommentRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Comment>
     */
    protected function model(): string
    {
        return Comment::class;
    }

    /**
     * Commentaires d'une vidéo avec l'auteur et la note qu'il a laissée
     *
     * @return list<array<string, mixed>>
     */
    public function forVideo(int $videoId): array
    {
        return $this->fetchRows(
            'SELECT c.id, c.comment, c.created_at,
                    u.id AS user_id, u.username, u.pic,
                    r.rate AS rate
             FROM comments c
             INNER JOIN users u ON u.id = c.user_id
             LEFT JOIN ratings r ON r.video_id = c.video_id AND r.user_id = c.user_id
             WHERE c.video_id = :video_id
             ORDER BY c.created_at DESC',
            ['video_id' => $videoId]
        );
    }

    /**
     * Commentaires récents de l'utilisateur avec la vidéo associée
     *
     * @return list<array<string, mixed>>
     */
    public function forUser(int $userId, int $limit = 5): array
    {
        return $this->fetchRows(
            'SELECT c.id, c.comment, c.created_at, v.id AS video_id, v.title, v.thumbnail
             FROM comments c
             INNER JOIN videos v ON v.id = c.video_id
             WHERE c.user_id = :user_id
             ORDER BY c.created_at DESC
             LIMIT ' . max(1, $limit),
            ['user_id' => $userId]
        );
    }

    public function countForUser(int $userId): int
    {
        $count = $this->fetchValue(
            'SELECT COUNT(*) FROM comments WHERE user_id = :user_id',
            ['user_id' => $userId]
        );
        return is_numeric($count) ? (int) $count : 0;
    }

    public function delete(int $commentId, int $userId): void
    {
        $this->executeStatement(
            'DELETE FROM comments WHERE id = :id AND user_id = :user_id',
            ['id' => $commentId, 'user_id' => $userId]
        );
    }
}
