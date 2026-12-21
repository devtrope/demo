<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Http\Exception\MethodNotAllowedException;
use Ludens\Http\Request;
use Ludens\Http\Support\HttpMethod;
use Ludens\Routing\RouteCollection;

final class RouteMatcher
{
    /**
     * @param Request $request
     * @param RouteCollection $routes
     * @return RouteMatch|null
     */
    public function match(Request $request, RouteCollection $routes): ?RouteMatch
    {
        $method = $request->method;
        /**
         * A HEAD request is the same as a GET except there's no body returned
         */
        if (HttpMethod::HEAD->name === $method) {
            $method = HttpMethod::GET->name;
        }

        $match = $this->find($method, $request->path, $routes);
        if (null !== $match) {
            return $match;
        }

        /**
         * If there's no route for the HTTP verb, we want to check if the path exists for another one.
         * In this case, it's not a 404 error because the route exist, it's just not the good method
         */
        $allowed = [];
        foreach (HttpMethod::cases() as $verb) {
            if ($verb->name !== $method && null !== $this->find($verb->name, $request->path, $routes)) {
                $allowed[] = $verb->name;
            }
        }

        if (false === empty($allowed)) {
            if (\in_array(HttpMethod::GET->name, $allowed, true)) {
                $allowed[] = HttpMethod::HEAD->name;
            }
            throw new MethodNotAllowedException($allowed);
        }
        return null;
    }

    /**
     * @param string $method
     * @param string $path
     * @param RouteCollection $routes
     * @return null|RouteMatch
     */
    private function find(string $method, string $path, RouteCollection $routes): ?RouteMatch
    {
        foreach ($routes->forMethod($method) as $route) {
            $parameters = RoutePattern::parse($route->path)->match($path);
            if (null !== $parameters) {
                return new RouteMatch($route, $parameters);
            }
        }
        return null;
    }
}
