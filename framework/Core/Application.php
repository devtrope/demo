<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Router\RoutesRegisterer;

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
                    $parameters[] = $explodedRequestPath[$index];
                    continue;
                }

                if ($pathElement !== $explodedRequestPath[$index]) {
                    continue 2;
                }
            }

            return \call_user_func_array([$callable[0], $callable[1]], $parameters);
        }

        return Response::text('Not found');
    }
}
