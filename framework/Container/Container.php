<?php

declare(strict_types=1);

namespace Ludens\Container;

use Closure;
use Exception;
use ReflectionClass;
use ReflectionNamedType;

class Container
{
    /**
     * @var array<string, object>
     */
    private array $instances = [];

    /**
     * @var array<string, Closure>
     */
    private array $factories = [];

    /**
     * @var array<string, true>
     */
    private array $resolving = [];

    public function set(string $identifer, object $instance): void
    {
        $this->instances[$identifer] = $instance;
    }

    public function bind(string $identifier, Closure $factory): void
    {
        $this->factories[$identifier] = $factory;
    }

    public function get(string $identifier): object
    {
        if (isset($this->instances[$identifier])) {
            return $this->instances[$identifier];
        }

        if (isset($this->resolving[$identifier])) {
            throw new Exception(\sprintf(
                "Circular dependency detected on %s",
                $identifier
            ));
        }

        $this->resolving[$identifier] = true;
        $instance = isset($this->factories[$identifier]) ? ($this->factories[$identifier])($this) : $this->build($identifier);
        unset($this->resolving[$identifier]);

        return $this->instances[$identifier] = $instance;
    }

    public function build(string $class): object
    {
        if (false === class_exists($class)) {
            throw new Exception(\sprintf(
                "Cannot resolve %s",
                $class
            ));
        }

        $reflection = new ReflectionClass($class);
        if (false === $reflection->isInstantiable()) {
            throw new Exception(\sprintf(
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

            throw new Exception(\sprintf(
                "Cannot resolve parameter %s of %s:__construct()",
                $parameter->getName(),
                $class
            ));
        }
        return new $class(...$arguments);
    }
}
