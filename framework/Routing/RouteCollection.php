<?php

declare(strict_types=1);

namespace Ludens\Routing;

use ArrayIterator;
use IteratorAggregate;
use Override;

/**
 * @implements IteratorAggregate<int, Route>
 */
final class RouteCollection implements IteratorAggregate
{
    /**
     * @var array<string, list<Route>>
     */
    private array $routes = [];

    public function add(Route $route): void
    {
        $this->routes[$route->method][] = $route;
    }

    /**
     * @param string $method
     * @return list<Route>
     */
    public function forMethod(string $method): array
    {
        if (false === isset($this->routes[$method])) {
            return [];
        }
        return $this->routes[$method];
    }

    public function forPath(string $method, string $path): ?Route
    {
        foreach ($this->forMethod($method) as $route) {
            if ($path === $route->path) {
                return $route;
            }
        }
        return null;
    }

    /**
     * @return ArrayIterator<int, Route>
     */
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
