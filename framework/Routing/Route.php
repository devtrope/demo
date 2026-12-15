<?php

declare(strict_types=1);

namespace Ludens\Routing;

final readonly class Route
{
    public function __construct(public string $method, public string $path, public string $controller, public string $action, public string $name)
    {}

    public function dynamicSegments(): int
    {
        return substr_count($this->path, '{');
    }
}
