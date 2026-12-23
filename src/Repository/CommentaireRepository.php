<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Commentaire;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Commentaire>
 */
final class CommentaireRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Commentaire>
     */
    protected function model(): string
    {
        return Commentaire::class;
    }

    /**
     * Commentaires d'une vidéo avec l'auteur et la note qu'il a laissée
     *
     * @return list<array<string, mixed>>
     */
    public function forVideo(int $videoId): array
    {
        return $this->fetchRows(
            'SELECT c.id, c.commentaire, c.date_commentaire,
                    u.id AS utilisateur_id, u.pseudo, u.pic,
                    n.note AS note
             FROM commentaires c
             INNER JOIN utilisateurs u ON u.id = c.utilisateur_id
             LEFT JOIN notes n ON n.video_id = c.video_id AND n.utilisateur_id = c.utilisateur_id
             WHERE c.video_id = :video_id
             ORDER BY c.date_commentaire DESC',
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
            'SELECT c.id, c.commentaire, c.date_commentaire, v.id AS video_id, v.titre, v.miniature
             FROM commentaires c
             INNER JOIN videos v ON v.id = c.video_id
             WHERE c.utilisateur_id = :utilisateur_id
             ORDER BY c.date_commentaire DESC
             LIMIT ' . max(1, $limit),
            ['utilisateur_id' => $userId]
        );
    }

    public function countForUser(int $userId): int
    {
        $count = $this->fetchValue(
            'SELECT COUNT(*) FROM commentaires WHERE utilisateur_id = :utilisateur_id',
            ['utilisateur_id' => $userId]
        );
        return is_numeric($count) ? (int) $count : 0;
    }

    public function delete(int $commentaireId, int $userId): void
    {
        $this->executeStatement(
            'DELETE FROM commentaires WHERE id = :id AND utilisateur_id = :utilisateur_id',
            ['id' => $commentaireId, 'utilisateur_id' => $userId]
        );
    }
}
