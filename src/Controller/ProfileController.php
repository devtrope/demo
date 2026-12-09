<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Attributes\Route;
use Ludens\Http\Response;

class ProfileController
{
    public function index(): Response
    {
        return Response::text('This is the profile page');
    }

    public function edit(string $userId): Response
    {
        return Response::text('This is the profile edition page for id ' . $userId);
    }

    #[Route('POST', '/profile/update')]
    public function update(): Response
    {
        return Response::text('Updated');
    }
}
