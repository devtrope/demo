<?php

declare(strict_types=1);

namespace Ludens\Http;

use Ludens\Http\Exception\SerializationException;
use Ludens\ORM\Attribute\Hidden;
use ReflectionClass;

final class Normalizer
{
    /**
     * @param mixed $value
     * @throws SerializationException
     * @return mixed
     */
    public static function normalize(mixed $value): mixed
    {
        if (null === $value || \is_scalar($value)) {
            return $value;
        }

        if (\is_object($value)) {
            return self::normalizeObject($value);
        }
        
        throw new SerializationException(\sprintf('Cannot serialize a value of type %s', get_debug_type($value)));
    }

    /**
     * @param object $object
     * @return object
     */
    private static function normalizeObject(object $object): object
    {
        $result = [];
        $class = new ReflectionClass($object::class);
        $properties = $class->getProperties();
        foreach ($properties as $property) {
            if ($property->isInitialized($object)) {
                if (false === empty($property->getAttributes(Hidden::class))) {
                    continue;
                }
                $result[$property->getName()] = self::normalize($property->getValue($object));
            }
        }
        return (object) $result;
    }
}
