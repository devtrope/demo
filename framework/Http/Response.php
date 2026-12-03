<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Response
{
    public function __construct(
        private string $body = '',
        private int $status = 200
    ) {}

    public static function text(string $text): Response
    {
        return new self($text);
    }

    public static function notFound(): Response
    {
        return new self('Not Found', 404);
    }

    public static function methodNotAllowed(): Response
    {
        return new self('Method Not Allowed', 405);
    }

    public function send(): void
    {
        http_response_code($this->status);
        echo $this->body;
    }
}
