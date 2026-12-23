<?php

declare(strict_types=1);

namespace Ludens\Routing;

use ReflectionNamedType;
use ReflectionParameter;

final class ParameterKind
{
    /**
     * A parameter typed with a class is injected, never read from the URL.
     * The Request comes from the pipeline, anything else from the container
     *
     * @param ReflectionParameter $parameter
     * @return bool
     */
    public static function isInjected(ReflectionParameter $parameter): bool
    {
        $type = $parameter->getType();
        return $type instanceof ReflectionNamedType && false === $type->isBuiltin();
    }
}
