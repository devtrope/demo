<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Ludens\Core\Configuration;
use Ludens\Http\Request;
use ReflectionMethod;
use ReflectionNamedType;

final class PathBuilder
{
    private const string DEFAULT_METHOD = 'index';

    public function __construct(private Configuration $configuration)
    {}

    public function build(ControllerDescriptor $controller, ReflectionMethod $method, bool $isDefaultController): string
    {
        $segments = [];

        if (false === $isDefaultController) {
            $segments[] = $controller->name;
        }

        if ($method->getName() !== $this->configuration->get('routing.default.method', self::DEFAULT_METHOD)) {
            $segments[] = $method->getName();
        }

        foreach ($method->getParameters() as $parameter) {
            /**
             * We want to avoid adding injected parameters to the path so we
             * add a verification to ignore them
             */
            $type = $parameter->getType();
            if ($type instanceof ReflectionNamedType && false === $type->isBuiltin() && is_a($type->getName(), Request::class, true)) {
                continue;
            }
            $segments[] = \sprintf('{%s:%s}', $parameter->getName(), $type);
        }

        return '/' . implode('/', $segments);
    }
}
