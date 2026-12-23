<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Paiement;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Paiement>
 */
final class PaiementRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Paiement>
     */
    protected function model(): string
    {
        return Paiement::class;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function forUser(int $userId): array
    {
        return $this->fetchRows(
            'SELECT id, reference, statut, montant, devise, date_paiement
             FROM paiements
             WHERE utilisateur_id = :utilisateur_id
             ORDER BY date_paiement DESC',
            ['utilisateur_id' => $userId]
        );
    }
}
