<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use Ludens\Database\Database;
use Ludens\Database\Exception\DatabaseException;
use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Database\QueryBuilder;
use PDO;

final class UserRepository
{
    public function __construct(private Database $database)
    {}

    public function model(): string
    {
        return User::class;
    }

    public function query(): QueryBuilder
    {
        return new QueryBuilder()->from($this->model());
    }

    public function all(): array
    {
        return $this->fetchAll($this->query());
    }

    public function find(int $primaryKey): ?object
    {
        return $this->fetchOne($this->query()->where('id = :id')->setParameter('id', $primaryKey));
    }

    public function findOrFail(int $primaryKey): object
    {
        if (null === $this->find($primaryKey)) {
            throw new RecordNotFoundException;
        }
        return $this->find($primaryKey);
    }

    private function fetchAll(QueryBuilder $builder): array
    {
        $statement = $this->database->getConnection()->prepare($builder->buildRequest());
        $statement->execute($builder->parameters);

        $results = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $record) {
            $results[] = $this->hydrate($record);
        }
        return $results;
    }

    private function fetchOne(QueryBuilder $builder): ?object
    {
        if (false === isset($this->fetchAll($builder)[0])) {
            return null;
        }
        return $this->fetchAll($builder)[0];
    }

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
