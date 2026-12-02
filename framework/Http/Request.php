<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Request
{
    public function __construct(private string $path)
    {}

    public static function capture(): Request
    {
        return new self($_SERVER['REQUEST_URI']);
    }

    public function getPath(): string
    {
        return $this->path;
    }
}
