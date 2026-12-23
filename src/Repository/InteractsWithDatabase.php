<?php

declare(strict_types=1);

namespace App\Repository;

use Ludens\Database\Database;
use Ludens\ORM\EntityMapper;
use PDO;

/**
 * Give a repository access to the raw connection for the queries that go
 * beyond what the QueryBuilder can express (joins, aggregates, updates).
 */
trait InteractsWithDatabase
{
    private Database $db;

    public function __construct(EntityMapper $entityMapper, Database $database)
    {
        parent::__construct($entityMapper, $database);
        $this->db = $database;
    }

    /**
     * @param array<string, mixed> $parameters
     * @return list<array<string, mixed>>
     */
    protected function fetchRows(string $sql, array $parameters = []): array
    {
        $statement = $this->db->getConnection()->prepare($sql);
        $statement->execute($parameters);
        /** @var list<array<string, mixed>> $rows */
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $rows;
    }

    /**
     * @param array<string, mixed> $parameters
     * @return array<string, mixed>|null
     */
    protected function fetchRow(string $sql, array $parameters = []): ?array
    {
        return $this->fetchRows($sql, $parameters)[0] ?? null;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    protected function fetchValue(string $sql, array $parameters = []): mixed
    {
        $statement = $this->db->getConnection()->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchColumn();
    }

    /**
     * @param array<string, mixed> $parameters
     */
    protected function executeStatement(string $sql, array $parameters = []): void
    {
        $this->db->getConnection()->prepare($sql)->execute($parameters);
    }
}
