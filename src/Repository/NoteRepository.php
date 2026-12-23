<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Note;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Note>
 */
final class NoteRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Note>
     */
    protected function model(): string
    {
        return Note::class;
    }

    public function noteForUser(int $videoId, int $userId): ?int
    {
        $note = $this->fetchValue(
            'SELECT note FROM notes WHERE video_id = :video_id AND utilisateur_id = :utilisateur_id',
            ['video_id' => $videoId, 'utilisateur_id' => $userId]
        );
        return is_numeric($note) ? (int) $note : null;
    }

    /**
     * @return array{moyenne: float, nbr_notes: int}
     */
    public function statistics(int $videoId): array
    {
        $row = $this->fetchRow(
            'SELECT COALESCE(AVG(note), 0) AS moyenne, COUNT(*) AS nbr_notes FROM notes WHERE video_id = :video_id',
            ['video_id' => $videoId]
        );
        return [
            'moyenne' => isset($row['moyenne']) && is_numeric($row['moyenne']) ? (float) $row['moyenne'] : 0.0,
            'nbr_notes' => isset($row['nbr_notes']) && is_numeric($row['nbr_notes']) ? (int) $row['nbr_notes'] : 0,
        ];
    }

    /**
     * Crée ou met à jour la note de l'utilisateur sur la vidéo
     */
    public function saveNote(int $videoId, int $userId, int $note): void
    {
        $this->executeStatement(
            'INSERT INTO notes (video_id, utilisateur_id, note) VALUES (:video_id, :utilisateur_id, :note)
             ON DUPLICATE KEY UPDATE note = VALUES(note)',
            ['video_id' => $videoId, 'utilisateur_id' => $userId, 'note' => $note]
        );
    }

    public function deleteNote(int $videoId, int $userId): void
    {
        $this->executeStatement(
            'DELETE FROM notes WHERE video_id = :video_id AND utilisateur_id = :utilisateur_id',
            ['video_id' => $videoId, 'utilisateur_id' => $userId]
        );
    }
}
