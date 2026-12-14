<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Registration\PathBuilder;
use Ludens\Core\Configuration;
use Ludens\Http\Response;
use Ludens\Routing\Route;
use Ludens\Routing\RouteCollection;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;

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
            $controller = ControllerDescriptor::fromFile($file, $this->config->get('controllerNamespace'), $this->config->get('controllerDirectory'));
            $reflection = new ReflectionClass($controller->class);
            $isDefault = [] !== $reflection->getAttributes(DefaultController::class);

            /**
             * @var ReflectionMethod $method
             */
            foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                /**
                 * @var ReflectionNamedType $returnType
                 */
                $returnType = $method->getReturnType();

                /**
                 * Avoid considering constructor and static methods as routes
                 * and reject public methods without a Response type as a return value
                 */
                if ($method->isConstructor() || $method->isStatic() || Response::class !== $returnType->getName()) {
                    continue;
                }

                $name = strtolower($controller->name) . '.' . strtolower($method->getName());

                /**
                 * If the route is registered manually we avoid registering it by its controller
                 * and method name
                 */
                if (false === empty($method->getAttributes(\Ludens\Routing\Attribute\Route::class))) {
                    $attribute = $method->getAttributes(\Ludens\Routing\Attribute\Route::class)[0];
                    $instance = $attribute->newInstance();
                    if (null !== $instance->name) {
                        $name = $instance->name;
                    }
                    if (null !== $instance->method && null !== $instance->path) {
                        $this->routes->add(new Route($instance->method, $instance->path, $reflection->getName(), $method->getName(), $name));
                        continue;
                    }
                }
                
                $path = $this->pathBuilder->build($controller, $method, $isDefault);
                $this->routes->add(new Route('GET', $path, $reflection->getName(), $method->getName(), $name));
            }
        }
        return $this->routes;
    }

    private function findControllerFiles(): array
    {
        return $this->rglob($this->config->get('controllerDirectory') . '*.php');
    }

    private function rglob(string $pattern): array
    {
        $controllerFiles = glob($pattern);
        foreach (glob(dirname($pattern) . '/*', GLOB_ONLYDIR | GLOB_NOSORT) as $directory) {
            foreach ($this->rglob($directory . '/' . basename($pattern)) as $directoryFile) {
                $controllerFiles[] = $directoryFile;
            }
        }
        return $controllerFiles;
    }
}
