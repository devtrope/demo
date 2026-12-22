<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use Ludens\Database\Database;
use Ludens\Database\Exception\RecordNotFoundException;
use Ludens\Database\QueryBuilder;
use Ludens\Http\Exception\NotFoundException;
use PDO;
use ReflectionClass;

final class UserRepository
{
    public function __construct(private QueryBuilder $builder, private Database $database)
    {}

    public function all(): array
    {
        $builder = $this->builder->from(User::class);
        $req = $this->database->getConnection()->prepare($builder->buildRequest());
        $req->execute($builder->parameters);
        $results = [];
        $reflection = new ReflectionClass($builder->model);

        foreach ($req as $record) {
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

    public function find(int $primaryKey): object
    {
        $builder = $this->builder->from(User::class)->where('id = :id')->setParameter('id', $primaryKey);
        $req = $this->database->getConnection()->prepare($builder->buildRequest());
        $req->execute($builder->parameters);
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new RecordNotFoundException;
        }
        
        $reflection = new ReflectionClass($builder->model);
        $instance = $reflection->newInstance();
        foreach ($record as $key => $value) {
            $setter = ucwords($key, '_');
            $setter = str_replace('_', '', $setter);
            $setter = "set{$setter}";
            $instance->{$setter}($value);
        }
        return $instance;
    }

    public function findOrFail(int $primaryKey): object
    {
        $builder = $this->builder->from(User::class)->where('id = :id')->setParameter('id', $primaryKey);
        $req = $this->database->getConnection()->prepare($builder->buildRequest());
        $req->execute($builder->parameters);
        if (false === $record = $req->fetch(PDO::FETCH_ASSOC)) {
            throw new NotFoundException;
        }
        
        $reflection = new ReflectionClass($builder->model);
        $instance = $reflection->newInstance();
        foreach ($record as $key => $value) {
            $setter = ucwords($key, '_');
            $setter = str_replace('_', '', $setter);
            $setter = "set{$setter}";
            $instance->{$setter}($value);
        }
        return $instance;
    }
}
