<?php

declare(strict_types=1);

namespace App\Service;

final class CsrfService
{
    public function token(): string
    {
        $token = $_SESSION['csrf_token'] ?? null;
        if (!is_string($token) || '' === $token) {
            $token = bin2hex(random_bytes(32));
            $_SESSION['csrf_token'] = $token;
        }
        return $token;
    }

    public function validate(?string $token): bool
    {
        $sessionToken = $_SESSION['csrf_token'] ?? null;
        return null !== $token && is_string($sessionToken) && hash_equals($sessionToken, $token);
    }
}
