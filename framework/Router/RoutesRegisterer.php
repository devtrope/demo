<?php

declare(strict_types=1);

namespace Ludens\Router;

use ReflectionClass;
use ReflectionMethod;

final class RoutesRegisterer
{

    public static function register(): array
    {
        $routes = [];
        $controllerDirectory = '../src/Controller/';
        $controllerFiles = glob($controllerDirectory . '*.php');
        
        foreach ($controllerFiles as $file) {
            $controller = str_replace($controllerDirectory, '', $file);
            $controller = 'App\\Controller\\' . str_replace('.php', '', $controller);
            $reflection = new ReflectionClass($controller);
            /**
             * @var ReflectionMethod $method
             */
            foreach ($reflection->getMethods() as $method) {
                $routes['/'] = [new $controller(), $method->getName()];
            }
        }

        return $routes;
    }
}
