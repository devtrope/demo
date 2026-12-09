<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Dispatcher;
use Ludens\Routing\RoutesRegisterer;

final class Application
{
    public static function run(Request $request): Response
    {
        $routes = RoutesRegisterer::register();
        return Dispatcher::dispatch($request, $routes);
    }
}
