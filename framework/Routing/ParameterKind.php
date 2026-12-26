<?php

declare(strict_types=1);

namespace Ludens\Routing;

use Ludens\ORM\Attribute\Entity;
use ReflectionClass;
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
        /**
         * There's a special case when an Entity is a parameter of a method
         * so we have to let it pass to make it pass through the Parameter
         * Caster
         */
        if ($type instanceof ReflectionNamedType && false === $type->isBuiltin()) {
            /**
             * @var class-string $name
             */
            $name = $type->getName();
            $class = new ReflectionClass($name);
            if (false === empty($class->getAttributes(Entity::class))) {
                return false;
            }
        }
        return $type instanceof ReflectionNamedType && false === $type->isBuiltin();
    }
}
