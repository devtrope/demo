<?php

declare(strict_types=1);

namespace Ludens\ORM;

use DateTimeImmutable;
use Ludens\Database\Exception\DatabaseException;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionProperty;

final class EntityMapper
{
    /**
     * @var array<string, ReflectionNamedType|null> $setterTypes
     */
    private array $setterTypes = [];

    public function __construct(private RepositoryResolver $repositoryResolver)
    {}

    /**
     * @template T of object
     * @param array<string, mixed> $record
     * @param class-string<T> $model
     * @throws DatabaseException
     * @return T
     */
    public function hydrate(array $record, string $model): object
    {
        $instance = new ($model)();

        foreach ($record as $column => $value) {
            /**
             * Manage the case of a foreign key with "_id" at the end of the column name
             */
            if (str_ends_with($column, '_id')) {
                $column = substr($column, 0, -3);
            }
            $setter = 'set' . str_replace('_', '', ucwords($column, '_'));
            if (false === method_exists($instance, $setter)) {
                throw new DatabaseException(\sprintf("%s has no %s() for column %s", $instance::class, $setter, $column));
            }
            $instance->{$setter}($this->fromDatabase($value, $this->setterType($instance, $setter)));
        }
        return $instance;
    }

        /**
     * Retrieve the type that the setter is waiting for and keep it in
     * a cache to avoid creating a ReflectionMethod for each row
     *
     * @param object $instance
     * @param string $setter
     * @return ReflectionNamedType|null
     */
    private function setterType(object $instance, string $setter): ?ReflectionNamedType
    {
        $key = $instance::class . '::' . $setter;
        if (false === \array_key_exists($key, $this->setterTypes)) {
            $instanceToString = $instance::class;
            $type = ReflectionMethod::createFromMethodName("{$instanceToString}::{$setter}")->getParameters()[0]->getType();
            $this->setterTypes[$key] = $type instanceof ReflectionNamedType ? $type : null;
        }
        return $this->setterTypes[$key];
    }

    /**
     * Convert the value received from the database to the value that the setter
     * is waiting for
     *
     * @param mixed $value
     * @param ReflectionNamedType|null $type
     * @return mixed
     */
    private function fromDatabase(mixed $value, ?ReflectionNamedType $type): mixed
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
            if (EntityInspector::isEntity($type->getName())) {
                return $this->repositoryResolver->for($type->getName())->findOrFail((int) $value);
            }
        }

        return $value;
    }

    /**
     * @param object $entity
     * @return array<float|int|string|null>
     */
    public function extract(object $entity): array
    {
        $values = [];

        foreach (new ReflectionClass($entity)->getProperties() as $property) {
            if ($property->isStatic() || false === $property->isInitialized($entity)) {
                continue;
            }

            $value = $property->getValue($entity);
            $column = $this->toSnakeCase($property->getName());
            if (\is_object($value) && EntityInspector::isEntityObject($value)) {
                $column .= '_id';
            }

            $values[$column] = $this->toDatabase($value);
        }

        return $values;
    }

    /**
     * @param object $entity
     * @param int $id
     * @return void
     */
    public function assignPrimaryKey(object $entity, int $id): void
    {
        new ReflectionProperty($entity, 'id')->setValue($entity, $id);
    }

    /**
     * @param mixed $value
     * @throws DatabaseException
     * @return null|int|float|string
     */
    private function toDatabase(mixed $value): null|int|float|string
    {
        if (null === $value) {
            return null;
        }

        if (\is_bool($value)) {
            return $value ? 1 : 0;
        }

        if (\is_int($value) || \is_float($value) || \is_string($value)) {
            return $value;
        }

        if (\is_object($value) && EntityInspector::isEntityObject($value)) {
            return $this->primaryKeyOf($value);
        }

        throw new DatabaseException(\sprintf("Cannot store a value of type %s", get_debug_type($value)));
    }

    /**
     * @param object $entity
     * @throws DatabaseException
     * @return int|null
     */
    public function primaryKeyOf(object $entity): ?int
    {
        if (false === property_exists($entity, 'id')) {
            throw new DatabaseException(\sprintf("%s has no 'id' property", $entity::class));
        }

        $property = new ReflectionProperty($entity, 'id');
        if (false === $property->isInitialized($entity)) {
            return null;
        }

        $id = $property->getValue($entity);

        if (\is_int($id)) {
            return $id;
        }
        return null;
    }

    /**
     * @param string $name
     * @return string
     */
    private function toSnakeCase(string $name): string
    {
        $snake = preg_replace('/(?<!^)[A-Z]/', '_$0', $name);
        if (false === \is_string($snake)) {
            throw new DatabaseException(\sprintf("Cannot convert %s to snake case", $name));
        }
        return strtolower($snake);
    }
}
