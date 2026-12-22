<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use App\Repository\UserRepository;
use Ludens\Database\QueryBuilder;
use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

#[DefaultController]
class HomeController
{
    public function __construct(private UserRepository $userRepository)
    {}

    public function index(): Response
    {
        return Response::view('index', ['users' => $this->userRepository->all()]);
    }

    #[Route('GET', '/about-us')]
    public function about(): Response
    {
        return Response::text('This is the about page');
    }
}
