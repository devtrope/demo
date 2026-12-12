<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Routing\Route;

final readonly class RouteMatch
{
    public function __construct(public Route $route, public array $values)
    {}
}
