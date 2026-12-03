<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Request
{
    public function __construct(
        private string $path,
        private string $method
    ) {}

    public static function capture(): Request
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = (string) parse_url($uri, PHP_URL_PATH);
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        return new self('/' . trim($path, '/'), $method);
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getMethod(): string
    {
        return $this->method;
    }
}
