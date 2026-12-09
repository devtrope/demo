<?php

declare(strict_types=1);

namespace Ludens\Routing;

use Ludens\Components\Caster;
use Ludens\Http\Request;
use Ludens\Http\Response;

final class Dispatcher
{
    public static function dispatch(Request $request): Response
    {
        if (false === empty(Route::getByMethodAndPath($request->method, $request->path))) {
            return \call_user_func_array(Route::getByMethodAndPath($request->method, $request->path), []);
        }

        foreach (Route::getAllRegistered($request->method) as $path => $callable) {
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
                $arguments[] = Caster::castValue($parameter['value'], $parameter['type']);
            }

            return \call_user_func_array([$callable[0], $callable[1]], $arguments);
        }

        return Response::text('Not found');
    }
}
