<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

final class ParameterCaster
{
    public static function castValue(string $value, string $type): mixed {
        if ('string' === $type) {
            return $value;
        }

        if ('int' === $type) {
            if (false === filter_var($value, FILTER_VALIDATE_INT)) {
                throw new \Exception("404 page not found");
            }
            return (int) $value;
        }

        throw new \InvalidArgumentException("Unsupported type $type");
    }
}
