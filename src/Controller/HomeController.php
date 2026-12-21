<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Database\Database;
use Ludens\Database\QueryBuilder;
use Ludens\Http\Request;
use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;
use PDO;

#[DefaultController]
class HomeController
{
    public function __construct(private QueryBuilder $builder)
    {}

    public function index(): Response
    {
        return Response::view('index', ['users' => $this->builder->select('*')->from('users')->all()]);
    }

    #[Route('GET', '/about-us')]
    public function about(): Response
    {
        return Response::text('This is the about page');
    }
}
