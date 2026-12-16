<?php

declare(strict_types=1);

namespace Ludens\Container;

use Closure;
use Ludens\Container\Exception\CircularDependencyException;
use Ludens\Container\Exception\UninstantiableClassException;
use Ludens\Container\Exception\UnresolvableClassException;
use Ludens\Container\Exception\UnresolvableParameterException;
use ReflectionClass;
use ReflectionNamedType;

class Container
{
    /**
     * @var array<string, object> $instances
     */
    private array $instances = [];

    /**
     * @var array<string, Closure> $factories
     */
    private array $factories = [];

    /**
     * @var array<string, true> $resolving
     */
    private array $resolving = [];

    /**
     * @param string $identifier
     * @param object $instance
     * @return void
     */
    public function set(string $identifier, object $instance): void
    {
        $this->instances[$identifier] = $instance;
    }

    /**
     * @param string $identifier
     * @param Closure $factory
     * @return void
     */
    public function bind(string $identifier, Closure $factory): void
    {
        $this->factories[$identifier] = $factory;
    }

    /**
     * @param string $identifier
     * @throws CircularDependencyException
     * @return object
     */
    public function get(string $identifier): object
    {
        if (isset($this->instances[$identifier])) {
            return $this->instances[$identifier];
        }

        if (isset($this->resolving[$identifier])) {
            throw new CircularDependencyException(\sprintf(
                "Circular dependency detected on %s",
                $identifier
            ));
        }

        $this->resolving[$identifier] = true;
        $instance = isset($this->factories[$identifier]) ? ($this->factories[$identifier])($this) : $this->build($identifier);
        unset($this->resolving[$identifier]);

        return $this->instances[$identifier] = $instance;
    }

    /**
     * @param string $class
     * @throws UnresolvableClassException
     * @throws UninstantiableClassException
     * @throws UnresolvableParameterException
     * @return object
     */
    public function build(string $class): object
    {
        if (false === class_exists($class)) {
            throw new UnresolvableClassException(\sprintf(
                "Cannot resolve %s",
                $class
            ));
        }

        $reflection = new ReflectionClass($class);
        if (false === $reflection->isInstantiable()) {
            throw new UninstantiableClassException(\sprintf(
                "%s is not instantiable",
                $class
            ));
        }

        $constructor = $reflection->getConstructor();
        if (null === $constructor) {
            return new $class();
        }

        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();
            
            if ($type instanceof ReflectionNamedType && false === $type->isBuiltin()) {
                $arguments[] = $this->get($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            throw new UnresolvableParameterException(\sprintf(
                "Cannot resolve parameter %s of %s::__construct()",
                $parameter->getName(),
                $class
            ));
        }
        return new $class(...$arguments);
    }
}
