<?php

declare(strict_types=1);

namespace Ludens\ORM;

use Ludens\Database\Database;
use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Database\QueryBuilder;
use PDO;

/**
 * @template T of object
 */
abstract class AbstractRepository
{
    /**
     * @var array<int, T|null> $loaded
     */
    private array $loaded = [];

    /**
     * @param EntityMapper $entityMapper
     * @param Database $database
     */
    public function __construct(private EntityMapper $entityMapper, private Database $database)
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
        if (false === \array_key_exists($primaryKey, $this->loaded)) {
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
            $results[] = $this->entityMapper->hydrate($record, $this->model());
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
     * @param T $entity
     * @return void
     */
    public function save(object $entity): void
    {
        $values = $this->entityMapper->extract($entity);

        if (null === $this->entityMapper->primaryKeyOf($entity)) {
            $this->insert($entity, $values);
            return;
        }

        $this->update($entity, $values);
    }

    /**
     * @param T $entity
     * @param array<float|int|string|null> $values
     * @return void
     */
    private function insert(object $entity, array $values): void
    {
        /**
         * The database generated the id so it must not be part of the INSERT
         */
        unset($values['id']);

        $columns = [];
        foreach (array_keys($values) as $column) {
            $columns[] = "`{$column}`";
        }

        $placeholders = [];
        foreach (array_keys($values) as $placeholder) {
            $placeholders[] = ":{$placeholder}";
        }

        $sql = \sprintf("INSERT INTO %s (%s) VALUES (%s)", $this->query()->table, implode(', ', $columns), implode(', ', $placeholders));
        
        $connection = $this->database->getConnection();
        $connection->prepare($sql)->execute($values);

        $id = (int) $connection->lastInsertId();
        $this->entityMapper->assignPrimaryKey($entity, $id);
        $this->loaded[$id] = $entity;
    }

    /**
     * @param T $entity
     * @param array<float|int|string|null> $values
     * @return void
     */
    private function update(object $entity, array $values): void
    {
        $columns = [];
        foreach (array_keys($values) as $column) {
            $columns[] = "`{$column}` = :{$column}";
        }

        $values['primary_key'] = $this->entityMapper->primaryKeyOf($entity);

        $sql = \sprintf("UPDATE %s SET %s WHERE %s", $this->query()->table, implode(', ', $columns), 'id = :primary_key');

        $connection = $this->database->getConnection();
        $connection->prepare($sql)->execute($values);
    }
}
