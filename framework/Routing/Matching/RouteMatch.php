<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Routing\Route;

final readonly class RouteMatch
{
    /**
     * @param Route $route
     * @param array<string, array<string, string>> $values
     */
    public function __construct(public Route $route, public array $values)
    {}
}
