<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Ludens\Core\Configuration;
use Ludens\Http\Request;
use ReflectionMethod;
use ReflectionNamedType;

final class PathBuilder
{
    /**
     * @var string
     */
    private const string DEFAULT_METHOD = 'index';

    /**
     * @param Configuration $configuration
     */
    public function __construct(private Configuration $configuration)
    {}

    /**
     * @param ControllerDescriptor $controller
     * @param ReflectionMethod $method
     * @param bool $isDefaultController
     * @return list<string>
     */
    public function build(ControllerDescriptor $controller, ReflectionMethod $method, bool $isDefaultController): array
    {
        $base = [];

        if (false === $isDefaultController) {
            $base[] = $controller->name;
        }

        if ($method->getName() !== $this->configuration->get('routing.default.method', self::DEFAULT_METHOD)) {
            $base[] = $method->getName();
        }

        $required = $optional = [];
        foreach ($method->getParameters() as $parameter) {
            /**
             * We want to avoid adding injected parameters to the path so we
             * add a verification to ignore them
             */
            $type = $parameter->getType();
            if ($type instanceof ReflectionNamedType && false === $type->isBuiltin() && is_a($type->getName(), Request::class, true)) {
                continue;
            }

            /**
             * If a parameter is nullable, we want to avoid having the '?' in the path,
             * and getName() does not keep the nullable value and only the parameter name
             */
            $typeName = 'string';
            if ($type instanceof ReflectionNamedType) {
                $typeName = $type->getName();
            }

            if ($parameter->isDefaultValueAvailable()) {
                $optional[] = \sprintf('{%s:%s}', $parameter->getName(), $typeName);
                continue;
            }

            $required[] = \sprintf('{%s:%s}', $parameter->getName(), $typeName);
        }

        $paths = [];
        $segments = [...$base, ...$required];
        $paths[] = '/' . implode('/', $segments);

        foreach ($optional as $segment) {
            $segments[] = $segment;
            $paths[] = '/' . implode('/', $segments);
        }

        return $paths;
    }
}
