<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

class ProfileController
{
    public function index(string $name): Response
    {
        return Response::text('This is the profile page of ' . $name);
    }

    public function edit(int $userId): Response
    {
        return Response::text('This is the profile edition page for id ' . $userId);
    }

    #[Route('POST', '/profile/update/{name}')]
    public function update(string $name): Response
    {
        return Response::text('Updated ' . $name);
    }
}
