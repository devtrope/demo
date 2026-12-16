<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Http\Exception\NotFoundException;

final class ParameterCaster
{
    public static function castValue(string $value, string $type): mixed {
        if ('string' === $type) {
            return $value;
        }

        if ('int' === $type) {
            if (false === filter_var($value, FILTER_VALIDATE_INT)) {
                throw new NotFoundException;
            }
            return (int) $value;
        }

        throw new \InvalidArgumentException("Unsupported type $type");
    }
}
