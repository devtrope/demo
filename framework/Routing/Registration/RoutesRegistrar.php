<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Exception;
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

    /**
     * Register the routes added manually with the Route attribute and automatically when
     * nothing is specified in the controllers
     *
     * @throws Exception
     * @return RouteCollection
     */
    public function register(): RouteCollection
    {
        foreach ($this->findControllerFiles() as $file) {
            $controller = ControllerDescriptor::fromFile($file, $this->config->get('controllerNamespace'), $this->config->get('controllerDirectory'));
            if (false === \class_exists($controller->class)) {
                throw new Exception(\sprintf(
                    "The %s class does not exist",
                    $controller->class
                ));
            }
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
                    if (null !== $instance->path) {
                        $httpMethod = 'GET';
                        if (null !== $instance->method) {
                            $httpMethod = $instance->method;
                        }
                        $this->routes->add(new Route($httpMethod, $instance->path, $reflection->getName(), $method->getName(), $name));
                        continue;
                    }
                }
                
                $path = $this->pathBuilder->build($controller, $method, $isDefault);
                $this->routes->add(new Route('GET', $path, $reflection->getName(), $method->getName(), $name));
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
        return $this->rglob($this->config->get('controllerDirectory') . '*.php');
    }

    /**
     * Recursive search of a specified pattern
     *
     * @param string $pattern
     * @throws Exception
     * @return list<string>
     */
    private function rglob(string $pattern): array
    {
        $controllerFiles = glob($pattern);
        if (false === $controllerFiles) {
            throw new Exception(\sprintf(
                "Could not access files for the %s pattern",
                $pattern
            ));
        }

        $directories = glob(dirname($pattern) . '/*', GLOB_ONLYDIR | GLOB_NOSORT);
        if (false === $directories) {
            throw new Exception(\sprintf(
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
}
