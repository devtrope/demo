<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Http\Exception\NotFoundException;
use Ludens\ORM\EntityInspector;
use Ludens\ORM\RepositoryResolver;
use Ludens\Routing\Exception\RoutingException;

final class ParameterCaster
{
    public function __construct(private RepositoryResolver $repositoryResolver)
    {}

    /**
     * @param string $value
     * @param string $type
     * @throws NotFoundException
     * @throws RoutingException
     * @return mixed
     */
    public function castValue(string $value, string $type): mixed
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

        /**
         * If the type doesn't match any of the PHP types, it's considered as an Entity passed through the method,
         * but if it's not, we throw an Exception
         */
        if (false === EntityInspector::isEntity($type)) {
            throw new RoutingException(\sprintf("Unsupported route parameter type %s", $type));
        }

        try {
            return $this->repositoryResolver->for($type)->findOrFail((int) $value);
        } catch (RecordNotFoundException) {
            throw new NotFoundException;
        }
    }
}
