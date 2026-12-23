<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Payment;
use App\Model\Purchase;
use App\Model\Subscription;
use App\Model\Type;
use App\Model\User;
use App\Model\Video;
use App\Repository\PaymentRepository;
use App\Repository\PurchaseRepository;
use App\Repository\SubscriptionRepository;
use DateTimeImmutable;
use InvalidArgumentException;
use Ludens\Database\Database;
use Throwable;

/**
 * Paiements par carte bancaire simulés : la carte est validée mais aucune
 * donnée bancaire n'est conservée, seule la trace du paiement l'est.
 */
final class PaymentService
{
    public function __construct(
        private Database $database,
        private PurchaseRepository $purchases,
        private SubscriptionRepository $subscriptions,
        private PaymentRepository $payments,
    ) {
    }

    /**
     * @return list<string>
     */
    public function validateCard(string $numero, string $expiration, string $cvc): array
    {
        $errors = [];
        $numero = (string) preg_replace('/\s+/', '', $numero);

        if (!ctype_digit($numero) || 16 !== strlen($numero)) {
            $errors[] = 'Le numéro de carte doit contenir 16 chiffres.';
        }

        if (1 !== preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiration)) {
            $errors[] = 'La date d\'expiration doit être au format MM/AA.';
        } else {
            $expirationDate = DateTimeImmutable::createFromFormat('!m/y', $expiration);
            if (false === $expirationDate || $expirationDate < new DateTimeImmutable('first day of this month')) {
                $errors[] = 'Cette carte est expirée.';
            }
        }

        if (!ctype_digit($cvc) || 3 !== strlen($cvc)) {
            $errors[] = 'Le cryptogramme doit contenir 3 chiffres.';
        }

        return $errors;
    }

    public function payVideo(User $user, Video $video, string $numero, string $expiration, string $cvc): void
    {
        $this->guardValidCard($numero, $expiration, $cvc);

        $connection = $this->database->getConnection();
        $connection->beginTransaction();
        try {
            $userId = $user->getId();
            $videoId = $video->getId();
            if (null !== $userId && null !== $videoId && !$this->purchases->exists($userId, $videoId)) {
                $this->purchases->save((new Purchase())->setUser($user)->setVideo($video));
            }
            $this->recordPayment($user, $video->getPrice() ?? 0, 'VIDEO-' . ($videoId ?? '0'));
            $connection->commit();
        } catch (Throwable $e) {
            $connection->rollBack();
            throw $e;
        }
    }

    public function payFormule(User $user, Type $formule, string $numero, string $expiration, string $cvc): void
    {
        $this->guardValidCard($numero, $expiration, $cvc);

        $connection = $this->database->getConnection();
        $connection->beginTransaction();
        try {
            $this->subscriptions->save(
                (new Subscription())
                    ->setType($formule)
                    ->setUser($user)
                    ->setActive(true)
                    ->setIsTrial(false)
            );
            $this->recordPayment($user, $formule->getPrice() ?? 0, 'ABO-' . ($formule->getId() ?? '0'));
            $connection->commit();
        } catch (Throwable $e) {
            $connection->rollBack();
            throw $e;
        }
    }

    public function startTrial(User $user, Type $formule): void
    {
        $this->subscriptions->save(
            (new Subscription())
                ->setType($formule)
                ->setUser($user)
                ->setActive(true)
                ->setIsTrial(true)
        );
    }

    private function guardValidCard(string $numero, string $expiration, string $cvc): void
    {
        $errors = $this->validateCard($numero, $expiration, $cvc);
        if ([] !== $errors) {
            throw new InvalidArgumentException(implode(' ', $errors));
        }
    }

    private function recordPayment(User $user, int $montant, string $reference): void
    {
        $this->payments->save(
            (new Payment())
                ->setReference(sprintf('%s-%s-%s', $reference, $user->getId() ?? '0', bin2hex(random_bytes(4))))
                ->setStatus('approved')
                ->setAmount($montant)
                ->setCurrency('EUR')
                ->setPayerEmail($user->getMail() ?? '')
                ->setUser($user)
        );
    }
}
