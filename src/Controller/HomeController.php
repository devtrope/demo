<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\HelloWorldService;
use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

#[DefaultController]
class HomeController
{
    public function index(UserRepository $userRepository, HelloWorldService $helloWorldService): Response
    {
        return Response::view('index', ['title' => $helloWorldService->sayHelloWorld(), 'users' => $userRepository->active()]);
    }

    #[Route('GET', '/about-us')]
    public function about(): Response
    {
        return Response::text('This is the about page');
    }
}
