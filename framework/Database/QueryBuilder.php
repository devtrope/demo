<?php

declare(strict_types=1);

namespace Ludens\Database;

use PDO;

final class QueryBuilder
{
    private string $columns;
    private string $table;
    private string $where;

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
        $req = $this->database->getConnection()->query("SELECT {$this->columns} FROM {$this->table}");
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(): mixed
    {
        $req = $this->database->getConnection()->query("SELECT {$this->columns} FROM {$this->table} WHERE {$this->where}");
        return $req->fetch(PDO::FETCH_ASSOC);
    }
}
