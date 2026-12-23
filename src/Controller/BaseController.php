<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Utilisateur;
use App\Service\AuthService;
use App\Service\CsrfService;
use App\Service\FlashService;
use Ludens\Http\Request;
use Ludens\Http\Response;
use RuntimeException;

abstract class BaseController
{
    public function __construct(
        protected AuthService $auth,
        protected FlashService $flash,
        protected CsrfService $csrf,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function view(string $template, array $data = []): Response
    {
        return Response::view($template, [
            ...$data,
            'currentUser' => $this->auth->user(),
            'flash' => $this->flash->all(),
            'csrfToken' => $this->csrf->token(),
        ]);
    }

    protected function redirect(string $path): Response
    {
        return Response::text('')->setStatus(302)->setHeader('Location', $path);
    }

    /**
     * Lit un champ de formulaire en chaîne de caractères, sans jamais propager
     * de tableau ou de valeur inattendue.
     */
    protected function inputString(Request $request, string $key): string
    {
        $value = $request->input($key);
        if (is_string($value)) {
            return $value;
        }
        return is_numeric($value) ? (string) $value : '';
    }

    protected function requireUser(): Utilisateur
    {
        /**
         * Les contrôleurs protégés passent par le AuthMiddleware, ce qui
         * garantit qu'un utilisateur est connecté ici
         */
        return $this->auth->user() ?? throw new RuntimeException('Utilisateur non connecté');
    }
}
