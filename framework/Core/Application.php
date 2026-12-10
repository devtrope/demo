<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Matching\Dispatcher;
use Ludens\Routing\Registration\RoutesRegistrar;

final class Application
{
    private array $configuration = [];
    private static ?Application $instance = null;

    public static function getInstance(): Application
    {
        if (null === self::$instance) {
            self::$instance = new Application();
        }
        return self::$instance;
    }

    public function loadConfiguration(array $configuration): void
    {
        $this->configuration = $configuration;
    }

    public function config(string $key, ?string $default = null): string
    {
        if (false === isset($this->configuration[$key])) {
            return $default;
        }
        return $this->configuration[$key];
    }

    public function run(Request $request): Response
    {
        $routes = RoutesRegistrar::register();
        return Dispatcher::dispatch($request, $routes);
    }
}
