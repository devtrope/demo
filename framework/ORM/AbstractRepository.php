<?php

declare(strict_types=1);

namespace Ludens\ORM;

use DateTimeImmutable;
use Ludens\Database\Database;
use Ludens\Database\Exception\DatabaseException;
use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Database\QueryBuilder;
use Ludens\ORM\Attribute\Entity;
use PDO;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;

/**
 * @template T of object
 */
abstract class AbstractRepository
{
    /**
     * @var array<string, ReflectionNamedType|null> $setterTypes
     */
    private array $setterTypes = [];

    /**
     * @var array<int, T|null> $loaded
     */
    private array $loaded = [];

    /**
     * @param RepositoryResolver $repositoryResolver
     * @param Database $database
     */
    public function __construct(private RepositoryResolver $repositoryResolver, private Database $database)
    {}

    /**
     * @return class-string<T>
     */
    abstract protected function model(): string;

    /**
     * @return QueryBuilder
     */
    protected function query(): QueryBuilder
    {
        return new QueryBuilder()->from($this->model());
    }

    /**
     * @return list<T>
     */
    public function all(): array
    {
        return $this->fetchAll($this->query());
    }

    /**
     * @param int $primaryKey
     * @return T|null
     */
    public function find(int $primaryKey): ?object
    {
        if (false === isset($this->loaded[$primaryKey])) {
            $this->loaded[$primaryKey] = $this->fetchOne($this->query()->where('id = :id')->setParameter('id', $primaryKey));
        }
        return $this->loaded[$primaryKey];
    }

    /**
     * @param int $primaryKey
     * @throws RecordNotFoundException
     * @return T
     */
    public function findOrFail(int $primaryKey): object
    {
        return $this->find($primaryKey) ?? throw new RecordNotFoundException;
    }

    /**
     * @param QueryBuilder $builder
     * @return list<T>
     */
    protected function fetchAll(QueryBuilder $builder): array
    {
        $statement = $this->database->getConnection()->prepare($builder->buildRequest());
        $statement->execute($builder->parameters);

        $results = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $record) {
            $results[] = $this->hydrate($record);
        }
        return $results;
    }

    /**
     * @param QueryBuilder $builder
     * @return T|null
     */
    protected function fetchOne(QueryBuilder $builder): ?object
    {
        return $this->fetchAll($builder)[0] ?? null;
    }

    /**
     * @param array<string, mixed> $record
     * @throws DatabaseException
     * @return T
     */
    private function hydrate(array $record): object
    {
        $instance = new ($this->model())();

        foreach ($record as $column => $value) {
            /**
             * Manage the case of a foreign key with "_id" at the end of the column name
             */
            if (str_ends_with($column, '_id')) {
                $column = str_replace('_id', '', $column);
            }
            $setter = 'set' . str_replace('_', '', ucwords($column, '_'));
            if (false === method_exists($instance, $setter)) {
                throw new DatabaseException(\sprintf("%s has no %s() for column %s", $instance::class, $setter, $column));
            }
            $instance->{$setter}($this->convert($value, $this->setterType($instance, $setter)));
        }
        return $instance;
    }

    /**
     * Retrieve the type that the setter is waiting for and keep it in
     * a cache to avoid creating a ReflectionMethod for each row
     *
     * @param T $instance
     * @param string $setter
     * @return ReflectionNamedType|null
     */
    private function setterType(object $instance, string $setter): ?ReflectionNamedType
    {
        if (false === \array_key_exists($setter, $this->setterTypes)) {
            $instanceToString = $instance::class;
            $type = ReflectionMethod::createFromMethodName("{$instanceToString}::{$setter}")->getParameters()[0]->getType();
            $this->setterTypes[$setter] = $type instanceof ReflectionNamedType ? $type : null;
        }
        return $this->setterTypes[$setter];
    }

    /**
     * Convert the value received from the database to the value that the setter
     * is waiting for
     *
     * @param mixed $value
     * @param ReflectionNamedType|null $type
     * @return mixed
     */
    private function convert(mixed $value, ?ReflectionNamedType $type): mixed
    {
        /**
         * The scalar validation is to avoid PHPStan errors on value being cast from mixed to anything
         * else
         */
        if (null === $value || null === $type || false === \is_scalar($value)) {
            return $value;
        }
        
        if ('bool' === $type->getName()) {
            return (bool) $value;
        }
        
        if ('int' === $type->getName()) {
            return (int) $value;
        }
        
        if ('float' === $type->getName()) {
            return (float) $value;
        }
        
        if ('string' === $type->getName()) {
            return (string) $value;
        }
        
        if (DateTimeImmutable::class === $type->getName()) {
            return new DateTimeImmutable((string) $value);
        }

        if (false === $type->isBuiltin()) {
            /**
             * @var class-string $model
             */
            $model = $type->getName();
            
            if ($this->isEntity($model)) {
                return $this->repositoryResolver->for($model)->findOrFail((int) $value);
            }
        }

        return $value;
    }

    /**
     * Check if a class is an entity or not because we want to resolve the repository only for
     * the models and not other built in classes from PHP
     *
     * @param class-string $class
     * @return bool
     */
    private function isEntity(string $class): bool
    {
        return [] !== new ReflectionClass($class)->getAttributes(Entity::class);
    }
}
