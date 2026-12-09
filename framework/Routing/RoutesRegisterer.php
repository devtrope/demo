<?php

declare(strict_types=1);

namespace Ludens\Routing;

use Exception;
use Ludens\Attributes\DefaultController;
use Ludens\Components\Controller;
use Ludens\Components\PathBuilder;
use Ludens\Core\Application;
use ReflectionClass;
use ReflectionMethod;

final class RoutesRegisterer
{
    public static function register(): RouteCollection
    {
        $routes = new RouteCollection();

        foreach (self::findControllerFiles() as $file) {
            $controller = Controller::fromFile($file, Application::getInstance()->config('controllerNamespace'));
            $reflection = new ReflectionClass($controller->class);
            $isDefault = [] !== $reflection->getAttributes(DefaultController::class);

            /**
             * @var ReflectionMethod $method
             */
            foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                /**
                 * Avoid considering constructor and static methods as routes
                 */
                if ($method->isConstructor() || $method->isStatic()) {
                    continue;
                }

                /**
                 * If the route is registered manually we avoid registering it by its controller
                 * and method name
                 */
                if (false === empty($method->getAttributes(\Ludens\Attributes\Route::class))) {
                    $attributes = $method->getAttributes(\Ludens\Attributes\Route::class);
                    foreach ($attributes as $attribute) {
                        $instance = $attribute->newInstance();
                        $routes->add(new Route($instance->method, $instance->path, [$reflection->newInstance(), $method->getName()]));
                        continue 2;
                    }
                }
                
                $path = new PathBuilder()->build($controller, $method, $isDefault);
                $routes->add(new Route('GET', $path, [$reflection->newInstance(), $method->getName()]));
            }
        }

        return $routes;
    }

    private static function findControllerFiles(): array
    {
        $controllerFiles = glob(Application::getInstance()->config('controllerDirectory') . '*.php');
        if (false === $controllerFiles) {
            throw new Exception(\sprintf(
                "The %s directory could not be read",
                Application::getInstance()->config('controllerDirectory')
            ));
        }
        return $controllerFiles;
    }
}
