<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Utilisateur;
use DateTimeImmutable;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Utilisateur>
 */
final class UtilisateurRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Utilisateur>
     */
    protected function model(): string
    {
        return Utilisateur::class;
    }

    /**
     * Retrouve un utilisateur à partir de son adresse mail ou de son pseudo
     */
    public function findByIdentifiant(string $identifiant): ?Utilisateur
    {
        return $this->fetchOne(
            $this->query()
                ->where('mail = :identifiant_mail OR pseudo = :identifiant_pseudo')
                ->setParameter('identifiant_mail', $identifiant)
                ->setParameter('identifiant_pseudo', $identifiant)
        );
    }

    public function findByMail(string $mail): ?Utilisateur
    {
        return $this->fetchOne(
            $this->query()->where('mail = :mail')->setParameter('mail', $mail)
        );
    }

    public function deleteUser(int $userId): void
    {
        $this->executeStatement('DELETE FROM utilisateurs WHERE id = :id', ['id' => $userId]);
    }

    public function pseudoExists(string $pseudo): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM utilisateurs WHERE pseudo = :pseudo',
            ['pseudo' => $pseudo]
        );
    }

    public function mailExists(string $mail): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM utilisateurs WHERE mail = :mail',
            ['mail' => $mail]
        );
    }

    public function mailBelongsToAnotherUser(string $mail, int $userId): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM utilisateurs WHERE mail = :mail AND id != :id',
            ['mail' => $mail, 'id' => $userId]
        );
    }

    public function updateMail(int $userId, string $mail): void
    {
        $this->executeStatement(
            'UPDATE utilisateurs SET mail = :mail WHERE id = :id',
            ['mail' => $mail, 'id' => $userId]
        );
    }

    public function updatePic(int $userId, string $pic): void
    {
        $this->executeStatement(
            'UPDATE utilisateurs SET pic = :pic WHERE id = :id',
            ['pic' => $pic, 'id' => $userId]
        );
    }

    public function confirmAccount(int $userId): void
    {
        $this->executeStatement(
            'UPDATE utilisateurs SET confirm = 1, confirm_key = NULL WHERE id = :id',
            ['id' => $userId]
        );
    }

    public function requestPasswordReset(int $userId, string $resetKeyHash, DateTimeImmutable $expires): void
    {
        $this->executeStatement(
            'UPDATE utilisateurs SET reset_key = :reset_key, reset_expires = :reset_expires WHERE id = :id',
            [
                'reset_key' => $resetKeyHash,
                'reset_expires' => $expires->format('Y-m-d H:i:s'),
                'id' => $userId,
            ]
        );
    }

    public function findByResetKey(string $resetKeyHash): ?Utilisateur
    {
        return $this->fetchOne(
            $this->query()
                ->where('reset_key = :reset_key')
                ->setParameter('reset_key', $resetKeyHash)
        );
    }

    public function resetPassword(int $userId, string $passwordHash): void
    {
        $this->executeStatement(
            'UPDATE utilisateurs SET pass = :pass, reset_key = NULL, reset_expires = NULL WHERE id = :id',
            ['pass' => $passwordHash, 'id' => $userId]
        );
    }
}
