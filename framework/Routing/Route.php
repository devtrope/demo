<?php

declare(strict_types=1);

namespace Ludens\Routing;

final readonly class Route
{
    /**
     * @param string $method
     * @param string $path
     * @param string $controller
     * @param string $action
     * @param string $name
     * @param list<string> $middleware
     */
    public function __construct(public string $method, public string $path, public string $controller, public string $action, public string $name, public array $middleware = [])
    {}

    /**
     * Return the number of dynamic segments retrieved from the route path
     *
     * @return int
     */
    public function dynamicSegments(): int
    {
        return substr_count($this->path, '{');
    }
}
