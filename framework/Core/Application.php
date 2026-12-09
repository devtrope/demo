<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Dispatcher;

final class Application
{
    public static function run(Request $request): Response
    {
        return Dispatcher::dispatch($request);
    }
}
