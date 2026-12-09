<?php

declare(strict_types=1);

namespace Ludens\Routing;

use ArrayIterator;
use Override;

final class RouteCollection implements \IteratorAggregate
{
    private array $routes = [];

    public function add(Route $route): void
    {
        $this->routes[$route->method][] = $route;
    }

    public function forMethod(string $method): array
    {
        if (false === isset($this->routes[$method])) {
            return [];
        }
        return $this->routes[$method];
    }

    public function forPath(string $method, string $path): Route
    {
        return $this->routes[$method][$path];
    }

    public function exists(string $method, string $path): bool
    {
        return isset($this->routes[$method][$path]);
    }

    #[Override]
    public function getIterator(): ArrayIterator
    {
        $routes = [];

        foreach ($this->routes as $routesByMethod) {
            foreach ($routesByMethod as $route) {
                $routes[] = $route;
            }
        }

        return new ArrayIterator($routes);
    }
}
