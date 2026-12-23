<?php

declare(strict_types=1);

namespace Ludens\ORM;

use Ludens\Container\Container;
use Ludens\Core\Configuration;
use Ludens\Database\Exception\DatabaseException;
use ReflectionClass;

/**
 * Resolve the repository of a model based on its name
 */
final class RepositoryResolver
{
    /**
     * @param Container $container
     * @param Configuration $configuration
     */
    public function __construct(private Container $container, private Configuration $configuration)
    {}

    /**
     * @param class-string $model
     * @return AbstractRepository<object>
     */
    public function for(string $model): AbstractRepository
    {
        $class = $this->configuration->get('orm.repository.namespace') . new ReflectionClass($model)->getShortName() . 'Repository';
        $repository = $this->container->get($class);
        if (false === $repository instanceof AbstractRepository) {
            throw new DatabaseException(\sprintf("%s must extend %s", $class, AbstractRepository::class));
        }
        return $repository;
    }
}
