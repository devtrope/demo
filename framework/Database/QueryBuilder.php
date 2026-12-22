<?php

declare(strict_types=1);

namespace Ludens\Database;

final class QueryBuilder
{
    /**
     * @var string $columns
     */
    public string $columns = '*';

    /**
     * @var null|string $table
     */
    public ?string $table = null;

    /**
     * @var null|string $where
     */
    public ?string $where = null;

    /**
     * @var array<string, mixed> $parameters
     */
    public array $parameters = [];

    /**
     * @var null|string
     */
    public ?string $model = null;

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
     * @return string
     */
    public function buildRequest(): string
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
