<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Attributes\DefaultController;
use Ludens\Attributes\Route;
use Ludens\Http\Response;

#[DefaultController]
class HomeController
{
    public function index(): Response
    {
        return Response::text('Hello World');
    }

    #[Route('GET', '/about-us')]
    public function about(): Response
    {
        return Response::text('This is the about page');
    }
}
