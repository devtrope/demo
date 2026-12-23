<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Container\Container;
use Ludens\Http\Exception\NotFoundException;
use Ludens\Http\Middleware\Pipeline;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\ParameterKind;
use Ludens\Routing\RouteCollection;
use ReflectionMethod;
use ReflectionNamedType;

final class Dispatcher
{
    /**
     * @param RouteMatcher $matcher
     * @param Container $container
     * @param Pipeline $pipeline
     * @param ParameterCaster $parameterCaster
     */
    public function __construct(private RouteMatcher $matcher, private Container $container, private Pipeline $pipeline, private ParameterCaster $parameterCaster)
    {}

    /**
     * @param Request $request
     * @param RouteCollection $routes
     * @throws NotFoundException
     * @return Response
     */
    public function dispatch(Request $request, RouteCollection $routes): Response
    {
        $match = $this->matcher->match($request, $routes);
        if (null === $match) {
            throw new NotFoundException;
        }

        $route = $match->route;
        $method = new ReflectionMethod($route->controller, $route->action);
        return $this->pipeline->run($request, $route->middleware, fn (Request $r) => $this->container->get($route->controller)->{$route->action}(...$this->arguments($method, $match, $r)));
    }

    /**
     * @param ReflectionMethod $method
     * @param RouteMatch $match
     * @param Request $request
     * @return array<string, mixed>
     */
    private function arguments(ReflectionMethod $method, RouteMatch $match, Request $request): array
    {
        $arguments = [];
        foreach ($method->getParameters() as $parameter) {
            $name = $parameter->getName();
            $type = $parameter->getType();

            if (ParameterKind::isInjected($parameter)) {
                /**
                 * @var ReflectionNamedType $type
                 */
                $argument = $request;
                if (Request::class !== $type->getName()) {
                    $argument = $this->container->get($type->getName());
                }
                $arguments[$name] = $argument;
                continue;
            }

            /**
             * Case of an optional parameter with a default value, we don't want the dispatcher to fail here,
             * so the value is ignored and the default value will be used
             */
            if (false === isset($match->values[$name])) {
                continue;
            }

            $arguments[$name] = $this->parameterCaster->castValue($match->values[$name]['value'], $match->values[$name]['type']);
        }
        return $arguments;
    }
}
