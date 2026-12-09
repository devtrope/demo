<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Attributes\Route;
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

    #[Route('POST', '/profile/update/{id:int}')]
    public function update(int $id): Response
    {
        return Response::text('Updated ' . $id);
    }
}
