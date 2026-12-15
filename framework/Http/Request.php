<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Request
{
    public function __construct(public readonly string $path, public readonly string $method)
    {}

    public static function capture(): Request
    {
        $server = Server::fromGlobals($_SERVER);
        return new self($server->get('request_uri', '/'), $server->get('request_method', 'GET'));
    }
}
