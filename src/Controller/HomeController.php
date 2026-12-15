<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Http\Request;
use Ludens\Routing\Attribute\DefaultController;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

#[DefaultController]
class HomeController
{
    public function index(Request $request): Response
    {
        $name = 'Quentin';
        if (isset($request->query['name'])) {
            $name = $request->query['name'];
        }
        return Response::view('index', ['name' => $name]);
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
