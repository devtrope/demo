<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Exception;
use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Registration\PathBuilder;
use Ludens\Core\Application;
use Ludens\Core\Configuration;
use Ludens\Routing\Route;
use Ludens\Routing\RouteCollection;
use ReflectionClass;
use ReflectionMethod;

final class RoutesRegistrar
{
    public function __construct(
        private Configuration $config,
        private RouteCollection $routes,
        private PathBuilder $pathBuilder
    ){}

    public function register(): RouteCollection
    {
        foreach ($this->findControllerFiles() as $file) {
            $controller = ControllerDescriptor::fromFile($file, $this->config->get('controllerNamespace'));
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
                if (false === empty($method->getAttributes(\Ludens\Routing\Attribute\Route::class))) {
                    $attributes = $method->getAttributes(\Ludens\Routing\Attribute\Route::class);
                    foreach ($attributes as $attribute) {
                        $instance = $attribute->newInstance();
                        $this->routes->add(new Route($instance->method, $instance->path, [$reflection->newInstance(), $method->getName()]));
                        continue;
                    }
                }
                
                $path = $this->pathBuilder->build($controller, $method, $isDefault);
                $this->routes->add(new Route('GET', $path, [$reflection->newInstance(), $method->getName()]));
            }
        }

        return $this->routes;
    }

    private function findControllerFiles(): array
    {
        $controllerFiles = glob($this->config->get('controllerDirectory') . '*.php');
        if (false === $controllerFiles) {
            throw new Exception(\sprintf(
                "The %s directory could not be read",
                $this->config->get('controllerDirectory')
            ));
        }
        return $controllerFiles;
    }
}
