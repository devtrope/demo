<?php

declare(strict_types=1);

namespace Ludens\Database;

use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Http\Exception\NotFoundException;
use PDO;

final class QueryBuilder
{
    private string $columns;
    private string $table;
    private ?string $where = null;

    public function __construct(private Database $database)
    {}

    public function select(string $columns): QueryBuilder
    {
        $this->columns = $columns;
        return $this;
    }

    public function from(string $table): QueryBuilder
    {
        $this->table = $table;
        return $this;
    }

    public function where(string $condition): QueryBuilder
    {
        $this->where = $condition;
        return $this;
    }

    public function all(): array
    {
        $req = $this->database->getConnection()->query($this->buildRequest());
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(): mixed
    {
        $req = $this->database->getConnection()->query($this->buildRequest());
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new RecordNotFoundException(\sprintf("Record not found in table `%s`", $this->table));
        }
        return $record;
    }

    public function findOrFail(): mixed
    {
        $req = $this->database->getConnection()->query($this->buildRequest());
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new NotFoundException;
        }
        return $record;
    }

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
