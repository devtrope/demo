<?php

declare(strict_types=1);

namespace Ludens\Router;

use Ludens\Attributes\DefaultController;
use ReflectionClass;
use ReflectionMethod;

final class RoutesRegisterer
{
    private const string DEFAULT_METHOD = 'index';

    public static function register(): array
    {
        $routes = [];
        $controllerDirectory = '../src/Controller/';
        $controllerFiles = glob($controllerDirectory . '*.php');
        
        foreach ($controllerFiles as $file) {
            $controller = str_replace($controllerDirectory, '', $file);
            $controllerName = str_replace('.php', '', $controller);
            $controller = 'App\\Controller\\' . $controllerName;
            $reflection = new ReflectionClass($controller);
            /**
             * @var ReflectionMethod $method
             */
            foreach ($reflection->getMethods() as $method) {
                $controllerParameter = self::formatController($controllerName);
                if (false === empty($reflection->getAttributes(DefaultController::class))) {
                    $controllerParameter = null;
                }
                $route = "/{$controllerParameter}";
                if (self::DEFAULT_METHOD !== $method->getName()) {
                    if (false === str_ends_with($route, '/')) {
                        $route .= '/';
                    }
                    $route .= $method->getName();
                }
                $routes[$route] = [new $controller(), $method->getName()];
            }
        }
        
        return $routes;
    }

    private static function formatController(string $controller): string
    {
        return mb_strtolower(str_replace('Controller', '', $controller));
    }
}
