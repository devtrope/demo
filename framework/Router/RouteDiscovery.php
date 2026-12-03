<?php

declare(strict_types=1);

namespace Ludens\Router;

use Ludens\Http\Response;
use Ludens\Router\Attribute\Route as RouteAttribute;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionMethod;

final class RouteDiscovery
{
    public function __construct(
        private string $controllerDirectory,
        private string $controllerNamespace = 'App\\Controller'
    ) {}

    /**
     * @return Route[]
     */
    public function discover(): array
    {
        $routes = [];
        $files = glob(rtrim($this->controllerDirectory, '/') . '/*.php') ?: [];

        foreach ($files as $file) {
            $class = $this->controllerNamespace . basename($file, '.php');

            if (!class_exists($class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);

            foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->isStatic() || $method->isAbstract() || str_starts_with($method->getName(), '__')) {
                    continue;
                }

                if ($method->getReturnType()?->getName() !== Response::class) {
                    continue;
                }

                foreach ($this->buildRoutes($class, $method) as $route) {
                    $routes[] = $route;
                }
            }
        }

        return $routes;
    }

    /**
     * @return Route[]
     */
    private function buildRoutes(string $class, ReflectionMethod $method): array
    {
        $routes = [];
        $attributes = $method->getAttributes(RouteAttribute::class, ReflectionAttribute::IS_INSTANCEOF);

        if ($attributes !== []) {
            foreach ($attributes as $attribute) {
                $routeAttribute = $attribute->newInstance();

                foreach ($routeAttribute->getMethods() as $httpMethod) {
                    $routes[] = new Route(
                        strtoupper($httpMethod),
                        $routeAttribute->getPath(),
                        $class,
                        $method->getName()
                    );
                }
            }

            return $routes;
        }

        $routes[] = new Route('GET', $this->conventionPath($class, $method->getName()), $class, $method->getName());

        return $routes;
    }

    private function conventionPath(string $class, string $action): string
    {
        $base = substr($class, strrpos($class, '\\') + 1);
        $base = (string) preg_replace('/Controller$/', '', $base);
        $slug = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '-$0', $base));

        if ($action === 'index') {
            return $slug === 'home' ? '/' : '/' . $slug;
        }

        return '/' . $slug . '/' . $action;
    }
}
