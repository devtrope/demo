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
        return \call_user_func_array($routes[$request->method][$request->path], []);
    }
}
