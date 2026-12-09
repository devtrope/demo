<?php

declare(strict_types=1);

namespace Ludens\Components;

use Ludens\Core\Application;
use ReflectionMethod;

final class PathBuilder
{
    public function build(Controller $controller, ReflectionMethod $method, bool $isDefaultController): string
    {
        $segments = [];

        if (false === $isDefaultController) {
            $segments[] = $controller->name;
        }

        if ($method->getName() !== Application::getInstance()->config('defaultMethod')) {
            $segments[] = $method->getName();
        }

        foreach ($method->getParameters() as $parameter) {
            $segments[] = \sprintf('{%s:%s}', $parameter->getName(), $parameter->getType());
        }

        return '/' . implode('/', $segments);
    }
}
