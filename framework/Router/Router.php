<?php

declare(strict_types=1);

namespace Ludens\Router;

use Ludens\Http\Request;

final class Router
{
    /**
     * @param Route[] $routes
     */
    public function __construct(private array $routes) {}

    public function match(Request $request): ?Route
    {
        foreach ($this->routes as $route) {
            if ($route->getPath() === $request->getPath() && $route->getMethod() === $request->getMethod()) {
                return $route;
            }
        }

        return null;
    }

    public function hasPath(string $path): bool
    {
        foreach ($this->routes as $route) {
            if ($route->getPath() === $path) {
                return true;
            }
        }

        return false;
    }
}
