<?php

declare(strict_types=1);

namespace Ludens\ORM;

use Ludens\Database\Database;
use Ludens\Database\Exception\DatabaseException;
use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Database\QueryBuilder;
use PDO;

/**
 * @template T of object
 */
abstract class AbstractRepository
{
    /**
     * @param Database $database
     */
    public function __construct(private Database $database)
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
        return $this->fetchOne($this->query()->where('id = :id')->setParameter('id', $primaryKey));
    }

    /**
     * @param int $primaryKey
     * @throws RecordNotFoundException
     * @return T
     */
    public function findOrFail(int $primaryKey): object
    {
        if (null === $this->find($primaryKey)) {
            throw new RecordNotFoundException;
        }
        return $this->find($primaryKey);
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
        if (false === isset($this->fetchAll($builder)[0])) {
            return null;
        }
        return $this->fetchAll($builder)[0];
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
            $setter = 'set' . str_replace('_', '', ucwords($column, '_'));
            if (false === method_exists($instance, $setter)) {
                throw new DatabaseException(\sprintf("%s has no %s() for column %s", $instance::class, $setter, $column));
            }
            $instance->{$setter}($value);
        }
        return $instance;
    }
}
