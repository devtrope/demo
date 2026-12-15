<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Container\Container;
use Ludens\Http\Exception\NotFoundException;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\RouteCollection;
use Ludens\View\ViewRenderer;
use ReflectionMethod;
use ReflectionNamedType;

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
        $method = new ReflectionMethod($route->controller, $route->action);
        $arguments = [];
        foreach ($method->getParameters() as $parameter) {
            $name = $parameter->getName();
            $type = $parameter->getType();

            /**
             * Inject automatically the Request object if it's needed in the method parameters
             */
            if ($type instanceof ReflectionNamedType && Request::class === $type->getName()) {
                $arguments[$name] = $request;
                continue;
            }

            $arguments[$name] = ParameterCaster::castValue($match->values[$name]['value'], $match->values[$name]['type']);
        }
        
        $response = $this->container->get($route->controller)->{$route->action}(...$arguments);
        if (null !== $response->template) {
            $response = $this->viewRenderer->render($response);
        }
        return $response;
    }
}
