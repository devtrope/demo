<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Http\Request;
use Ludens\Routing\RouteCollection;

final class RouteMatcher
{
    public function match(Request $request, RouteCollection $routes): ?RouteMatch
    {
        if ($routes->exists($request->method, $request->path)) {
            return new RouteMatch($routes->forPath($request->method, $request->path), []);
        }

        foreach ($routes->forMethod($request->method) as $route) {
            $segments = explode('/', trim($route->path, '/'));
            $parts = explode('/', trim($request->path, '/'));

            if (\count($segments) !== \count($parts)) {
                continue;
            }

            $parameters = [];
            foreach ($segments as $index => $segment) {
                if (str_starts_with($segment, '{')) {
                    $segmentTypedValue = explode(':', trim(trim($segment, '}'), '{'));
                    $type = 'string';
                    if (isset($segmentTypedValue[1])) {
                        $type = $segmentTypedValue[1];
                    }
                    $parameters[$segmentTypedValue[0]] = ['type' => $type, 'value' => $parts[$index]];
                    continue;
                }

                if ($segment !== $parts[$index]) {
                    continue 2;
                }
            }

            return new RouteMatch($route, $parameters);
        }

        return null;
    }
}
