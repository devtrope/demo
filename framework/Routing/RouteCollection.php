<?php

declare(strict_types=1);

namespace Ludens\Routing;

use ArrayIterator;
use IteratorAggregate;
use Ludens\Routing\Exception\RoutingException;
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

    /**
     * @param Route $route
     * @return void
     */
    public function add(Route $route): void
    {
        if (null !== $this->forPath($route->method, $route->path)) {
            throw new RoutingException(\sprintf("Duplicated route encountered, %s is already registered", $route->path));
        }

        $this->routes[$route->method][] = $route;
        /**
         * There's a competition between the routes with and without dynamic segments, and it can give confusing results, so
         * we want to make routes without dynamic segments prioritary over those with dynamic segments
         */
        usort($this->routes[$route->method], fn (Route $a, Route $b) => $a->dynamicSegments() <=> $b->dynamicSegments());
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

    /**
     * @param string $method
     * @param string $path
     * @return Route|null
     */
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
