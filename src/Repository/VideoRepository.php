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
        'recent' => 'v.date_ajout DESC',
        'prix_asc' => 'v.prix ASC, v.date_ajout DESC',
        'prix_desc' => 'v.prix DESC, v.date_ajout DESC',
        'note' => 'moyenne DESC, nbr_notes DESC, v.date_ajout DESC',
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
        int $utilisateurId,
        string $search = '',
        string $type = 'tous',
        array $themeIds = [],
        string $tri = 'recent',
        ?int $limit = null,
    ): array {
        $parameters = ['utilisateur_id_select' => $utilisateurId];
        $conditions = [];

        if ('' !== $search) {
            $conditions[] = '(v.titre LIKE :search_titre OR v.description LIKE :search_description)';
            $parameters['search_titre'] = '%' . $search . '%';
            $parameters['search_description'] = '%' . $search . '%';
        }

        if ('gratuites' === $type) {
            $conditions[] = 'v.gratuite = 1';
        } elseif ('payantes' === $type) {
            $conditions[] = 'v.gratuite = 0';
        } elseif ('achetees' === $type) {
            $conditions[] = 'EXISTS (SELECT 1 FROM achats a WHERE a.video_id = v.id AND a.utilisateur_id = :utilisateur_id_filter)';
            $parameters['utilisateur_id_filter'] = $utilisateurId;
        }

        if ([] !== $themeIds) {
            $placeholders = [];
            foreach ($themeIds as $index => $themeId) {
                $placeholders[] = ':theme_' . $index;
                $parameters['theme_' . $index] = $themeId;
            }
            $conditions[] = 'v.theme_id IN (' . implode(', ', $placeholders) . ')';
        }

        $sql = 'SELECT v.id, v.titre, v.description, v.gratuite, v.lien, v.miniature, v.prix, v.date_ajout,
                       t.nom AS theme_nom, t.couleur AS theme_couleur,
                       COALESCE(AVG(n.note), 0) AS moyenne,
                       COUNT(n.id) AS nbr_notes,
                       EXISTS (SELECT 1 FROM achats a WHERE a.video_id = v.id AND a.utilisateur_id = :utilisateur_id_select) AS achete
                FROM videos v
                INNER JOIN themes t ON t.id = v.theme_id
                LEFT JOIN notes n ON n.video_id = v.id';

        if ([] !== $conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' GROUP BY v.id, t.nom, t.couleur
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
            'SELECT v.id, v.titre, v.description, v.lien, v.miniature, v.date_ajout, t.nom AS theme_nom, t.couleur AS theme_couleur
             FROM videos v
             INNER JOIN themes t ON t.id = v.theme_id
             WHERE v.gratuite = 1
             ORDER BY v.date_ajout DESC
             LIMIT 1'
        );
    }
}
