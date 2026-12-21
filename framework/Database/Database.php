<?php

declare(strict_types=1);

namespace Ludens\Database;

use Ludens\Core\Configuration;
use Ludens\Database\Exception\DatabaseException;
use PDO;
use PDOException;

final class Database
{
    /**
     * @var null|PDO $connection
     */
    private ?PDO $connection = null;

    /**
     * @param Configuration $configuration
     */
    public function __construct(private Configuration $configuration)
    {}

    /**
     * @throws DatabaseException
     * @return PDO
     */
    public function getConnection(): PDO
    {
        if (null === $this->connection) {
            $dsn = \sprintf("mysql:host=%s;dbname=%s;charset=utf8mb4;port=%s", $this->configuration->get('database.host'), $this->configuration->get('database.name'), $this->configuration->get('database.port'));
            $user = $this->configuration->get('database.user');
            if (\is_bool($user)) {
                $user = null;
            }
            $password = $this->configuration->get('database.password');
            if (\is_bool($password)) {
                $password = null;
            }

            try {
                $this->connection = new PDO($dsn, $user, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                throw new DatabaseException($e->getMessage());
            }
        }
        return $this->connection;
    }
}
