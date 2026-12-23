<?php

declare(strict_types=1);

namespace Ludens\ORM;

use Ludens\ORM\Attribute\Entity;
use ReflectionClass;

final class EntityInspector
{
    /**
     * Check if a class is an entity or not because we want to resolve the repository only for
     * the models and not other built in classes from PHP
     *
     * @phpstan-assert-if-true class-string $class
     * @return bool
     */
    public static function isEntity(string $class): bool
    {
        return class_exists($class) && [] !== new ReflectionClass($class)->getAttributes(Entity::class);
    }

    /**
     * @param object $object
     * @return bool
     */
    public static function isEntityObject(object $object): bool
    {
        return [] !== new ReflectionClass($object)->getAttributes(Entity::class);
    }
}
