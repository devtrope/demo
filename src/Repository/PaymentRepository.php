<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Payment;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Payment>
 */
final class PaymentRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Payment>
     */
    protected function model(): string
    {
        return Payment::class;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forUser(int $userId): array
    {
        return $this->fetchRows(
            'SELECT id, reference, status, amount, currency, created_at
             FROM payments
             WHERE user_id = :user_id
             ORDER BY created_at DESC',
            ['user_id' => $userId]
        );
    }
}
