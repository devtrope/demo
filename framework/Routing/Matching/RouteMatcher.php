<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Http\Request;
use Ludens\Routing\RouteCollection;

final class RouteMatcher
{
    public function match(Request $request, RouteCollection $routes): ?RouteMatch
    {
        foreach ($routes->forMethod($request->method) as $route) {
            $parameters = RoutePattern::parse($route->path)->match($request->path);
            if (null === $parameters) {
                continue;
            }
            return new RouteMatch($route, $parameters);
        }
        return null;
    }
}
