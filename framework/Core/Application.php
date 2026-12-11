<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Container\Container;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Matching\Dispatcher;
use Ludens\Routing\Registration\RoutesRegistrar;

final class Application extends Container
{
    public function __construct(Configuration $config)
    {
        $this->set(self::class, $this);
        $this->set(Configuration::class, $config);
    }

    public function run(Request $request): Response
    {
        $routes = $this->get(RoutesRegistrar::class)->register();
        return $this->get(Dispatcher::class)->dispatch($request, $routes);
    }
}
