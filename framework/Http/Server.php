<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Server
{
    /**
     * @param array<mixed> $server
     */
    private function __construct(private array $server)
    {}

    /**
     * @param array<mixed> $server
     * @return Server
     */
    public static function fromGlobals(array $server): Server
    {
        return new self($server);
    }

    /**
     * @param string $key
     * @param string $default
     * @return string
     */
    public function get(string $key, string $default): string
    {
        if (false === isset($this->server[strtoupper($key)]) || false === \is_string($this->server[strtoupper($key)])) {
            return $default;
        }
        return $this->server[strtoupper($key)];
    }
}
