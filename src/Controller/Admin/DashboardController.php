<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use Ludens\Http\Response;
use Ludens\Routing\Attribute\Route;

class DashboardController
{
    #[Route(name: 'admin.dashboard')]
    public function index(): Response
    {
        return Response::text('This is the admin dashboard');
    }
}
