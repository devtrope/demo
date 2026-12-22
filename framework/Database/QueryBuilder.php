<?php

declare(strict_types=1);

namespace Ludens\Database;

use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Http\Exception\NotFoundException;
use PDO;
use ReflectionClass;

final class QueryBuilder
{
    /**
     * @var string $columns
     */
    private string $columns = '*';

    /**
     * @var null|string $table
     */
    private ?string $table = null;

    /**
     * @var null|string $where
     */
    private ?string $where = null;

    /**
     * @var array<string, mixed> $parameters
     */
    private array $parameters = [];

    /**
     * @var null|string
     */
    private ?string $model = null;

    /**
     * @param Database $database
     */
    public function __construct(private Database $database)
    {}

    /**
     * @param string $columns
     * @return QueryBuilder
     */
    public function select(string $columns): QueryBuilder
    {
        $this->columns = $columns;
        return $this;
    }

    /**
     * @param string $model
     * @return QueryBuilder
     */
    public function from(string $model): QueryBuilder
    {
        /**
         * We build the table name from the model class string
         */
        $table = str_replace('App\\Model\\', '', $model);
        $table = mb_strtolower($table);
        $this->table = $table . 's';

        $this->model = $model;

        return $this;
    }

    /**
     * @param string $condition
     * @return QueryBuilder
     */
    public function where(string $condition): QueryBuilder
    {
        $this->where = $condition;
        return $this;
    }

    /**
     * @param string $name
     * @param mixed $value
     * @return QueryBuilder
     */
    public function setParameter(string $name, mixed $value): QueryBuilder
    {
        $this->parameters[$name] = $value;
        return $this;
    }

    /**
     * @return array<object>
     */
    public function all(): array
    {
        $req = $this->database->getConnection()->prepare($this->buildRequest());
        $req->execute($this->parameters);
        $results = [];
        foreach ($req as $record) {
            $reflection = new ReflectionClass($this->model);
            $instance = $reflection->newInstance();

            foreach ($record as $key => $value) {
                $setter = ucwords($key, '_');
                $setter = str_replace('_', '', $setter);
                $setter = "set{$setter}";
                $instance->{$setter}($value);
            }

            $results[] = $instance;
        }
        return $results;
    }

    /**
     * @throws RecordNotFoundException
     * @return object
     */
    public function find(): object
    {
        $req = $this->database->getConnection()->prepare($this->buildRequest());
        $req->execute($this->parameters);
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new RecordNotFoundException(\sprintf("Record not found in table `%s`", $this->table));
        }

        $reflection = new ReflectionClass($this->model);
        $instance = $reflection->newInstance();
        foreach ($record as $key => $value) {
            $setter = ucwords($key, '_');
            $setter = str_replace('_', '', $setter);
            $setter = "set{$setter}";
            $instance->{$setter}($value);
        }
        return $instance;
    }

    /**
     * @throws NotFoundException
     * @return object
     */
    public function findOrFail(): object
    {
        $req = $this->database->getConnection()->prepare($this->buildRequest());
        $req->execute($this->parameters);
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new NotFoundException;
        }
        
        $reflection = new ReflectionClass($this->model);
        $instance = $reflection->newInstance();
        foreach ($record as $key => $value) {
            $setter = ucwords($key, '_');
            $setter = str_replace('_', '', $setter);
            $setter = "set{$setter}";
            $instance->{$setter}($value);
        }
        return $instance;
    }

    /**
     * @return string
     */
    private function buildRequest(): string
    {
        $request = [];
        $request[] = "SELECT";
        $request[] = $this->columns;
        $request[] = "FROM";
        $request[] = $this->table;
        if (null !== $this->where) {
            $request[] = "WHERE";
            $request[] = $this->where;
        }
        return implode(' ', $request);
    }
}
