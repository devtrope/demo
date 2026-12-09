<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Request
{
    public function __construct(public readonly string $path, public readonly string $method)
    {}

    public static function capture(): Request
    {
        return new self($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
    }
}
