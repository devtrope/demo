<?php

declare(strict_types=1);

namespace Ludens\Core;

use Exception;
use InvalidArgumentException;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\RoutesRegisterer;

final class Application
{
    public static function run(Request $request): Response
    {
        $routes = RoutesRegisterer::register();
        /**
         * Check the exact route name in the routes array first
         */
        if (isset($routes[$request->method][$request->path])) {
            return \call_user_func_array($routes[$request->method][$request->path], []);
        }

        foreach ($routes[$request->method] as $path => $callable) {
            $explodedPath = explode('/', trim($path, '/'));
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
                $arguments[] = self::castValue($parameter['value'], $parameter['type']);
            }

            return \call_user_func_array([$callable[0], $callable[1]], $arguments);
        }

        return Response::text('Not found');
    }

    private static function castValue(string $value, string $type): mixed {
        if ('string' === $type) {
            return $value;
        }

        if ('int' === $type) {
            if (false === filter_var($value, FILTER_VALIDATE_INT)) {
                throw new Exception("404 page not found");
            }
            return (int) $value;
        }

        throw new InvalidArgumentException("Unsupported type $type");
    }
}
