<?php

declare(strict_types=1);

namespace App\Service;

final class FlashService
{
    public function success(string $message): void
    {
        $this->add('success', $message);
    }

    public function error(string $message): void
    {
        $this->add('error', $message);
    }

    /**
     * @return list<array{type: string, message: string}>
     */
    public function all(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        if (!is_array($messages)) {
            return [];
        }
        $flash = [];
        foreach ($messages as $message) {
            if (is_array($message) && isset($message['type'], $message['message']) && is_string($message['type']) && is_string($message['message'])) {
                $flash[] = ['type' => $message['type'], 'message' => $message['message']];
            }
        }
        return $flash;
    }

    private function add(string $type, string $message): void
    {
        $flash = $_SESSION['flash'] ?? [];
        if (!is_array($flash)) {
            $flash = [];
        }
        $flash[] = ['type' => $type, 'message' => $message];
        $_SESSION['flash'] = $flash;
    }
}
