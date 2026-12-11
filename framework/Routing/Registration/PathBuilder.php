<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Ludens\Core\Configuration;
use ReflectionMethod;

final class PathBuilder
{
    public function __construct(private Configuration $config)
    {}

    public function build(ControllerDescriptor $controller, ReflectionMethod $method, bool $isDefaultController): string
    {
        $segments = [];

        if (false === $isDefaultController) {
            $segments[] = $controller->name;
        }

        if ($method->getName() !== $this->config->get('defaultMethod')) {
            $segments[] = $method->getName();
        }

        foreach ($method->getParameters() as $parameter) {
            $segments[] = \sprintf('{%s:%s}', $parameter->getName(), $parameter->getType());
        }

        return '/' . implode('/', $segments);
    }
}
