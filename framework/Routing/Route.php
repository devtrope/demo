<?php

declare(strict_types=1);

namespace Ludens\Routing;

final class Route
{
    private static array $routes = [];

    public static function register(string $method, string $path, array $callback)
    {
        if (false === isset(self::$routes[$method])) {
            self::$routes[$method] = [];
        }
        self::$routes[$method][$path] = $callback;
    }

    public static function getByMethodAndPath(string $method, string $path): array
    {
        if (false === isset(self::$routes[$method][$path])) {
            return [];
        }
        return self::$routes[$method][$path];
    }

    public static function getAllRegistered(?string $method = null): array
    {
        if (null === $method) {
            return self::$routes;
        }

        if (false === isset(self::$routes[$method])) {
            return [];
        }
        
        return self::$routes[$method];
    }
}
