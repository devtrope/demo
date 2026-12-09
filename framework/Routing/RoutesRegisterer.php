<?php

declare(strict_types=1);

namespace Ludens\Routing;

use Ludens\Attributes\DefaultController;
use Ludens\Core\Application;
use ReflectionClass;
use ReflectionMethod;
use ReflectionParameter;

final class RoutesRegisterer
{
    private const string DEFAULT_METHOD = 'index';

    public static function register(): RouteCollection
    {
        $routeCollection = new RouteCollection();
        $controllerFiles = glob(Application::getInstance()->config('controllerDirectory') . '*.php');
        foreach ($controllerFiles as $file) {
            $controller = str_replace(Application::getInstance()->config('controllerDirectory'), '', $file);
            $controllerName = str_replace('.php', '', $controller);
            $controller = Application::getInstance()->config('controllerNamespace') . $controllerName;
            $reflection = new ReflectionClass($controller);
            /**
             * @var ReflectionMethod $method
             */
            foreach ($reflection->getMethods() as $method) {
                /**
                 * If the route is registered manually we avoid registering it by its controller
                 * and method name
                 */
                if (false === empty($method->getAttributes(\Ludens\Attributes\Route::class))) {
                    $attributes = $method->getAttributes(\Ludens\Attributes\Route::class);
                    foreach ($attributes as $attribute) {
                        $instance = $attribute->newInstance();
                        $routeCollection->add(new Route($instance->method, $instance->path, [new $controller(), $method->getName()]));
                        continue 2;
                    }
                }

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
                if (false === empty($method->getParameters())) {
                    /**
                     * @var ReflectionParameter $parameter
                     */
                    foreach ($method->getParameters() as $parameter) {
                        $route .= "/{" . $parameter->getName() . ":" . $parameter->getType() . "}";
                    }
                }
                $routeCollection->add(new Route('GET', $route, [new $controller(), $method->getName()]));
            }
        }
        return $routeCollection;
    }

    private static function formatController(string $controller): string
    {
        return mb_strtolower(str_replace('Controller', '', $controller));
    }
}
