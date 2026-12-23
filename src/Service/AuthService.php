<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Utilisateur;
use App\Repository\UtilisateurRepository;

final class AuthService
{
    public function __construct(private UtilisateurRepository $users)
    {
    }

    public function user(): ?Utilisateur
    {
        $id = $_SESSION['user_id'] ?? null;
        if (!is_numeric($id)) {
            return null;
        }
        $user = $this->users->find((int) $id);
        if (null === $user) {
            $this->logout();
            return null;
        }
        return $user;
    }

    public function login(Utilisateur $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->getId();
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie((string) session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
    }
}
