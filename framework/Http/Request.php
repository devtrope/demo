<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Request
{
    /**
     * @param string $path
     * @param string $method
     * @param array<int|string, array<mixed>|string> $query
     */
    public function __construct(public readonly string $path, public readonly string $method, public readonly array $query = [])
    {}

    public static function capture(): Request
    {
        $server = Server::fromGlobals($_SERVER);

        /**
         * We want to remove the query string from the path if there is one to keep only the
         * path itself and isolate the query into a specific argument from the request
         */
        $uri = $server->get('request_uri', '/');
        $path = strstr($uri, '?', before_needle: true);
        if (false === $path) {
            $path = $uri;
        }
        parse_str($server->get('query_string', ''), $query);
        return new self($path, $server->get('request_method', 'GET'), $query);
    }

    /**
     * @param string $key
     * @return array<mixed>|string|null
     */
    public function get(string $key): null|array|string
    {
        if (false === isset($this->query[$key])) {
            return null;
        }
        return $this->query[$key];
    }
}
