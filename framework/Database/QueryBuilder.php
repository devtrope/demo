<?php

declare(strict_types=1);

namespace Ludens\Database;

use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Http\Exception\NotFoundException;
use PDO;

final class QueryBuilder
{
    /**
     * @var null|string $columns
     */
    private ?string $columns = null;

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
     * @param string $table
     * @return QueryBuilder
     */
    public function from(string $table): QueryBuilder
    {
        $this->table = $table;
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
     * @return array<mixed>
     */
    public function all(): array
    {
        $req = $this->database->getConnection()->prepare($this->buildRequest());
        $req->execute($this->parameters);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @throws RecordNotFoundException
     * @return mixed
     */
    public function find(): mixed
    {
        $req = $this->database->getConnection()->prepare($this->buildRequest());
        $req->execute($this->parameters);
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new RecordNotFoundException(\sprintf("Record not found in table `%s`", $this->table));
        }
        return $record;
    }

    /**
     * @throws NotFoundException
     * @return mixed
     */
    public function findOrFail(): mixed
    {
        $req = $this->database->getConnection()->prepare($this->buildRequest());
        $req->execute($this->parameters);
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new NotFoundException;
        }
        return $record;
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
