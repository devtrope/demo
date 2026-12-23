<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Video;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Video>
 */
final class VideoRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    private const array TRIS = [
        'recent' => 'v.created_at DESC',
        'prix_asc' => 'v.price ASC, v.created_at DESC',
        'prix_desc' => 'v.price DESC, v.created_at DESC',
        'note' => 'average DESC, number_ratings DESC, v.created_at DESC',
    ];

    /**
     * @return class-string<Video>
     */
    protected function model(): string
    {
        return Video::class;
    }

    /**
     * Catalogue des vidéos avec la thématique, la note moyenne et le statut
     * d'achat pour l'utilisateur donné. 0 est passé comme utilisateur pour
     * un visiteur anonyme.
     *
     * @param list<int> $themeIds
     * @return list<array<string, mixed>>
     */
    public function catalogue(
        int $userId,
        string $search = '',
        string $type = 'tous',
        array $themeIds = [],
        string $tri = 'recent',
        ?int $limit = null,
    ): array {
        $parameters = ['user_id_select' => $userId];
        $conditions = [];

        if ('' !== $search) {
            $conditions[] = '(v.title LIKE :search_titre OR v.description LIKE :search_description)';
            $parameters['search_title'] = '%' . $search . '%';
            $parameters['search_description'] = '%' . $search . '%';
        }

        if ('gratuites' === $type) {
            $conditions[] = 'v.free = 1';
        } elseif ('payantes' === $type) {
            $conditions[] = 'v.free = 0';
        } elseif ('achetees' === $type) {
            $conditions[] = 'EXISTS (SELECT 1 FROM purchases p WHERE p.video_id = v.id AND p.user_id = :user_id_filter)';
            $parameters['user_id_filter'] = $userId;
        }

        if ([] !== $themeIds) {
            $placeholders = [];
            foreach ($themeIds as $index => $themeId) {
                $placeholders[] = ':theme_' . $index;
                $parameters['theme_' . $index] = $themeId;
            }
            $conditions[] = 'v.topic_id IN (' . implode(', ', $placeholders) . ')';
        }

        $sql = 'SELECT v.id, v.title, v.description, v.free, v.link, v.thumbnail, v.price, v.created_at,
                       t.name AS topic_name, t.color AS topic_color,
                       COALESCE(AVG(r.rate), 0) AS average,
                       COUNT(r.id) AS number_ratings,
                       EXISTS (SELECT 1 FROM purchases p WHERE p.video_id = v.id AND p.user_id = :user_id_select) AS achete
                FROM videos v
                INNER JOIN topics t ON t.id = v.topic_id
                LEFT JOIN ratings r ON r.video_id = v.id';

        if ([] !== $conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' GROUP BY v.id, t.name, t.color
                  ORDER BY ' . (self::TRIS[$tri] ?? self::TRIS['recent']);

        if (null !== $limit) {
            $sql .= ' LIMIT ' . max(1, $limit);
        }

        return $this->fetchRows($sql, $parameters);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function latestFree(): ?array
    {
        return $this->fetchRow(
            'SELECT v.id, v.title, v.description, v.link, v.thumbnail, v.created_at, t.name AS topic_name, t.color AS topic_color
             FROM videos v
             INNER JOIN topics t ON t.id = v.topic_id
             WHERE v.free = 1
             ORDER BY v.created_at DESC
             LIMIT 1'
        );
    }
}
