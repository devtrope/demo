<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Http\Exception\NotFoundException;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\RouteCollection;

final class Dispatcher
{
    public static function dispatch(Request $request, RouteCollection $routes): Response
    {
        if ($routes->exists($request->method, $request->path)) {
            return \call_user_func_array($routes->forPath($request->method, $request->path)->callback, []);
        }

        foreach ($routes->forMethod($request->method) as $route) {
            $explodedPath = explode('/', trim($route->path, '/'));
            $explodedRequestPath = explode('/', trim($request->path, '/'));

            if (\count($explodedPath) !== \count($explodedRequestPath)) {
                continue;
            }

            $parameters = [];
            foreach ($explodedPath as $index => $pathElement) {
                if (str_starts_with($pathElement, '{')) {
                    $explodedPathElement = explode(':', trim(trim($pathElement, '}'), '{'));
                    $type = 'string';
                    if (isset($explodedPathElement[1])) {
                        $type = $explodedPathElement[1];
                    }
                    $parameters[] = ['type' => $type, 'value' => $explodedRequestPath[$index]];
                    continue;
                }

                if ($pathElement !== $explodedRequestPath[$index]) {
                    continue 2;
                }
            }
            
            $arguments = [];
            foreach ($parameters as $index => $parameter) {
                $arguments[] = ParameterCaster::castValue($parameter['value'], $parameter['type']);
            }

            return \call_user_func_array([$route->callback[0], $route->callback[1]], $arguments);
        }

        throw new NotFoundException("Page not found");
    }
}
