<?php

declare(strict_types=1);

namespace App\Model;

use Ludens\Database\Database;
use PDO;

final class User
{
    /**
     * @param Database $database
     */
    public function __construct(private Database $database)
    {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $req = $this->database->getConnection()->query('SELECT * FROM users');
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}
