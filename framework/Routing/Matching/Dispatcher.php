<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Container\Container;
use Ludens\Http\Exception\NotFoundException;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\RouteCollection;
use Ludens\View\ViewRenderer;

final class Dispatcher
{
    public function __construct(private RouteMatcher $matcher, private Container $container, private ViewRenderer $viewRenderer)
    {}

    public function dispatch(Request $request, RouteCollection $routes): Response
    {
        $match = $this->matcher->match($request, $routes);
        if (null === $match) {
            throw new NotFoundException("Page not found");
        }

        $route = $match->route;
        $arguments = [];
        foreach ($match->values as $name => $parameters) {
            $arguments[$name] = ParameterCaster::castValue($parameters['value'], $parameters['type']);
        }
        
        $response = $this->container->get($route->controller)->{$route->action}(...$arguments);
        if (null !== $response->template) {
            $response = $this->viewRenderer->render($response);
        }
        return $response;
    }
}
