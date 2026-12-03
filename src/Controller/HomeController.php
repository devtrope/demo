<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Http\Response;

class HomeController
{
    public function index(): Response
    {
        return Response::text('Hello World');
    }

    public function about(): Response
    {
        return Response::text('About page');
    }
}
