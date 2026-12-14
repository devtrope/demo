<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\HelloWorldService;
use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

#[DefaultController]
class HomeController
{
    public function __construct(private HelloWorldService $helloWorldService)
    {}

    public function index(): Response
    {
        return Response::text($this->helloWorldService->sayHelloWorld());
    }

    #[Route('GET', '/about-us')]
    public function about(): Response
    {
        return Response::text('This is the about page ' . $this->text());
    }

    public function text(): string
    {
        return 'This is my text';
    }
}
