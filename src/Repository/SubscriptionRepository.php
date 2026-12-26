<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Subscription;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Subscription>
 */
final class SubscriptionRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Subscription>
     */
    protected function model(): string
    {
        return Subscription::class;
    }

    /**
     * Abonnement actif le plus récent de l'utilisateur, avec les informations
     * de la formule et les dates de fin calculées.
     *
     * @return array<string, mixed>|null
     */
    public function activeForUser(int $userId): ?array
    {
        return $this->fetchRow(
            'SELECT s.id, s.created_at, s.is_trial,
                    t.id AS theme_id, t.name AS theme_name, t.price, t.duration, t.trial,
                    DATE_ADD(s.created_at, INTERVAL t.duration DAY) AS end_date,
                    DATE_ADD(s.created_at, INTERVAL t.trial DAY) AS end_date_trial
             FROM subscriptions s
             INNER JOIN types t ON t.id = s.type_id
             WHERE s.user_id = :user_id AND s.active = 1
             ORDER BY s.created_at DESC
             LIMIT 1',
            ['user_id' => $userId]
        );
    }

    public function hasActiveForUser(int $userId): bool
    {
        $subscription = $this->activeForUser($userId);
        if (null === $subscription) {
            return false;
        }
        $endDate = $subscription['is_trial']
            ? $subscription['end_date_trial']
            : $subscription['end_date'];
        return is_string($endDate) && strtotime($endDate) >= time();
    }

    public function hasAlreadyTrial(int $userId, int $themeId): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM subscriptions WHERE user_id = :user_id AND type_id = :type_id AND is_trial = 1',
            ['user_id' => $userId, 'type_id' => $themeId]
        );
    }

    public function stopActiveForUser(int $userId): void
    {
        $this->executeStatement(
            'UPDATE subscriptions SET active = 0 WHERE user_id = :user_id AND active = 1',
            ['user_id' => $userId]
        );
    }
}
