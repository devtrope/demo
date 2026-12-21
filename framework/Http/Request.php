<?php

declare(strict_types=1);

namespace Ludens\Http;

use Ludens\Http\Support\HttpMethod;

final class Request
{
    /**
     * @param string $path
     * @param string $method
     * @param array<int|string, array<mixed>|string> $query
     * @param array<int|string, mixed> $body
     */
    public function __construct(
        public readonly string $path,
        public readonly string $method,
        public readonly array $query = [],
        public readonly array $body = []
    ){}

    /**
     * @return Request
     */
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
        return new self($path, $server->get('request_method', HttpMethod::GET->name), $query, self::captureBody($server));
    }

    /**
     * @param string $key
     * @return array<mixed>|string|null
     */
    public function query(string $key): null|array|string
    {
        if (false === isset($this->query[$key])) {
            return null;
        }
        return $this->query[$key];
    }

    /**
     * @param string $key
     * @return mixed
     */
    public function input(string $key): mixed
    {
        if (false === isset($this->body[$key])) {
            return null;
        }
        return $this->body[$key];
    }

    /**
     * @param Server $server
     * @return array<int|string, mixed>
     */
    private static function captureBody(Server $server): array
    {
        if (str_starts_with($server->get('content_type', ''), 'application/json')) {
            $decoded = json_decode((string) file_get_contents('php://input'), true);
            if (false === \is_array($decoded)) {
                return [];
            }
            return $decoded;
        }
        return $_POST;
    }
}
