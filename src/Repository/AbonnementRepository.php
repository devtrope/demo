<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Abonnement;
use Ludens\ORM\AbstractRepository;

/**
 * @extends AbstractRepository<Abonnement>
 */
final class AbonnementRepository extends AbstractRepository
{
    use InteractsWithDatabase;

    /**
     * @return class-string<Abonnement>
     */
    protected function model(): string
    {
        return Abonnement::class;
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
            'SELECT a.id, a.date_souscription, a.est_essai,
                    f.id AS formule_id, f.nom AS formule_nom, f.prix, f.duree_jours, f.essai_jours,
                    DATE_ADD(a.date_souscription, INTERVAL f.duree_jours DAY) AS date_fin,
                    DATE_ADD(a.date_souscription, INTERVAL f.essai_jours DAY) AS date_fin_essai
             FROM abonnements a
             INNER JOIN formules f ON f.id = a.formule_id
             WHERE a.utilisateur_id = :utilisateur_id AND a.actif = 1
             ORDER BY a.date_souscription DESC
             LIMIT 1',
            ['utilisateur_id' => $userId]
        );
    }

    public function hasActiveForUser(int $userId): bool
    {
        $abonnement = $this->activeForUser($userId);
        if (null === $abonnement) {
            return false;
        }
        $dateFin = $abonnement['est_essai']
            ? $abonnement['date_fin_essai']
            : $abonnement['date_fin'];
        return is_string($dateFin) && strtotime($dateFin) >= time();
    }

    public function hasAlreadyTrial(int $userId, int $formuleId): bool
    {
        return (bool) $this->fetchValue(
            'SELECT COUNT(*) FROM abonnements WHERE utilisateur_id = :utilisateur_id AND formule_id = :formule_id AND est_essai = 1',
            ['utilisateur_id' => $userId, 'formule_id' => $formuleId]
        );
    }

    public function stopActiveForUser(int $userId): void
    {
        $this->executeStatement(
            'UPDATE abonnements SET actif = 0 WHERE utilisateur_id = :utilisateur_id AND actif = 1',
            ['utilisateur_id' => $userId]
        );
    }
}
