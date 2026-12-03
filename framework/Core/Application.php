<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Router\RouteDiscovery;
use Ludens\Router\Router;

final class Application
{
    public static function run(Request $request): Response
    {
        $discovery = new RouteDiscovery(dirname(__DIR__, 2) . '/src/Controller');
        $router = new Router($discovery->discover());

        $route = $router->match($request);

        if ($route === null) {
            return $router->hasPath($request->getPath())
                ? Response::methodNotAllowed()
                : Response::notFound();
        }

        $controller = new ($route->getController())();

        return $controller->{$route->getAction()}();
    }
}
