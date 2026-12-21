<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Attribute\Route as RouteAttribute;
use Ludens\Routing\Registration\PathBuilder;
use Ludens\Core\Configuration;
use Ludens\Http\Attribute\WithMiddleware;
use Ludens\Http\Response;
use Ludens\Routing\Exception\RoutingException;
use Ludens\Routing\Route;
use Ludens\Routing\RouteCollection;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;

final class RoutesRegistrar
{
    /**
     * @param Configuration $configuration
     * @param RouteCollection $routes
     * @param PathBuilder $pathBuilder
     */
    public function __construct(
        private Configuration $configuration,
        private RouteCollection $routes,
        private PathBuilder $pathBuilder
    ){}

    /**
     * Register the routes added manually with the Route attribute and automatically when
     * nothing is specified in the controllers
     *
     * @throws RoutingException
     * @return RouteCollection
     */
    public function register(): RouteCollection
    {
        foreach ($this->findControllerFiles() as $file) {
            $controller = ControllerDescriptor::fromFile(
                $file,
                $this->configuration->get('routing.controller.namespace'),
                $this->configuration->path('routing.controller.directory')
            );
            if (false === \class_exists($controller->class)) {
                throw new RoutingException(\sprintf(
                    "The %s class does not exist",
                    $controller->class
                ));
            }

            /**
             * @var ReflectionClass<object> $reflection
             */
            $reflection = new ReflectionClass($controller->class);
            $isDefault = [] !== $reflection->getAttributes(DefaultController::class);
            $classMiddleware = $this->manageMiddlewareFor($reflection);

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
                if (false === empty($method->getAttributes(RouteAttribute::class))) {
                    $attributes = $method->getAttributes(RouteAttribute::class);
                    foreach ($attributes as $attribute) {
                        $instance = $attribute->newInstance();
                        if (null !== $instance->name) {
                            $name = $instance->name;
                        }
                        if (null !== $instance->path) {
                            $middleware = array_values(array_unique([...$classMiddleware, ...$this->manageMiddlewareFor($method)]));
                            $this->routes->add(new Route($instance->method, $instance->path, $reflection->getName(), $method->getName(), $name, $middleware));
                            continue;
                        }
                    }
                }
                
                $paths = $this->pathBuilder->build($controller, $method, $isDefault);
                $middleware = array_values(array_unique([...$classMiddleware, ...$this->manageMiddlewareFor($method)]));
                foreach ($paths as $path) {
                    $this->routes->add(new Route('GET', $path, $reflection->getName(), $method->getName(), $name, $middleware));
                }
            }
        }
        return $this->routes;
    }

    /**
     * Return the controller files found in the controller directory given in the configuration
     *
     * @return list<string>
     */
    private function findControllerFiles(): array
    {
        return $this->rglob($this->configuration->path('routing.controller.directory') . '*.php');
    }

    /**
     * Recursive search of a specified pattern
     *
     * @param string $pattern
     * @throws RoutingException
     * @return list<string>
     */
    private function rglob(string $pattern): array
    {
        $controllerFiles = glob($pattern);
        if (false === $controllerFiles) {
            throw new RoutingException(\sprintf(
                "Could not access files for the %s pattern",
                $pattern
            ));
        }

        $directories = glob(dirname($pattern) . '/*', GLOB_ONLYDIR | GLOB_NOSORT);
        if (false === $directories) {
            throw new RoutingException(\sprintf(
                "Could not access files for the %s pattern",
                dirname($pattern) . '/*'
            ));
        }

        foreach ($directories as $directory) {
            foreach ($this->rglob($directory . '/' . basename($pattern)) as $directoryFile) {
                $controllerFiles[] = $directoryFile;
            }
        }
        return $controllerFiles;
    }

    /**
     * Return the middleware registered for a controller or a method of the controller
     *
     * @param ReflectionClass<object>|ReflectionMethod $target
     * @return list<string>
     */
    private function manageMiddlewareFor(ReflectionClass|ReflectionMethod $target): array
    {
        $middleware = [];
        foreach ($target->getAttributes(WithMiddleware::class) as $attribute) {
            $middleware[] = $attribute->newInstance()->middleware;
        }
        return $middleware;
    }
}
