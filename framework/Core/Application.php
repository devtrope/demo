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
    public function __construct(Configuration $configuration)
    {
        $this->set(self::class, $this);
        $this->set(Configuration::class, $configuration);
    }

    public function loadErrorHandling(): Application
    {
        $whoops = new \Whoops\Run;
        $whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
        $whoops->register();
        return $this;
    }

    public function run(Request $request): Response
    {
        /**
         * @var RoutesRegistrar $registrar
         */
        $registrar = $this->get(RoutesRegistrar::class);
        $routes = $registrar->register();

        /**
         * @var Dispatcher $dispatcher
         */
        $dispatcher = $this->get(Dispatcher::class);
        return $dispatcher->dispatch($request, $routes);
    }
}
