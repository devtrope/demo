<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Http\Exception\NotFoundException;
use Ludens\Routing\Exception\RoutingException;

final class ParameterCaster
{
    /**
     * @param string $value
     * @param string $type
     * @throws NotFoundException
     * @throws RoutingException
     * @return mixed
     */
    public static function castValue(string $value, string $type): mixed
    {
        if ('string' === $type) {
            return $value;
        }

        if ('int' === $type) {
            if (false === filter_var($value, FILTER_VALIDATE_INT)) {
                throw new NotFoundException;
            }
            return (int) $value;
        }

        if ('bool' === $type) {
            $bool = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (null === $bool) {
                throw new NotFoundException;
            }
            return $bool;
        }

        throw new RoutingException(\sprintf("Unsupported type %s", $type));
    }
}
