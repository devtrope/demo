<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use Ludens\Http\Response;

class DashboardController
{
    public function index(): Response
    {
        return Response::text('This is the admin dashboard');
    }
}
