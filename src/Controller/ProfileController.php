<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Http\Response;
use Ludens\Router\Attribute\Route;

class ProfileController
{
    public function index(): Response
    {
        return Response::text('Profile page');
    }

    public function settings(): Response
    {
        return Response::text('Profile settings');
    }

    #[Route('/api/profile', methods: ['POST'])]
    public function update(): Response
    {
        return Response::text('Profile updated');
    }
}
