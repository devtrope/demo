<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\User;
use Ludens\Core\Configuration;

/**
 * Envoi des e-mails transactionnels.
 *
 * Workaround en attendant la configuration d'un serveur SMTP : les messages
 * sont journalisés et, en environnement local, le code est aussi affiché
 * dans les messages flash pour permettre de tester le parcours complet.
 */
final class MailerService
{
    public function __construct(private Configuration $configuration, private FlashService $flash)
    {
    }

    public function sendConfirmationCode(User $user, string $code): void
    {
        $this->deliver(
            $user,
            'Confirmez votre inscription',
            sprintf("Bonjour %s,\n\nBienvenue sur DON'T ATUNE ! Votre code de confirmation est : %s", $user->getFirstName(), $code),
            $code
        );
    }

    public function sendPasswordResetCode(User $user, string $code): void
    {
        $this->deliver(
            $user,
            'Réinitialisation de votre mot de passe',
            sprintf("Bonjour %s,\n\nVoici votre code de réinitialisation : %s. Il est valable pendant 1 heure.", $user->getFirstName(), $code),
            $code
        );
    }

    private function deliver(User $user, string $subject, string $body, string $code): void
    {
        error_log(sprintf('[mail] To: %s | Subject: %s | Body: %s', $user->getMail(), $subject, $body));

        if ('local' === $this->configuration->get('app.env')) {
            $this->flash->success(sprintf('[Local] E-mail simulé pour %s — votre code : %s', $user->getMail(), $code));
        }
    }
}
