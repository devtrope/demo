<?php

declare(strict_types=1);

namespace App\Controller;

use Ludens\Http\Request;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

class ProfileController
{
    public function index(): Response
    {
        return Response::text('This is the profile page');
    }

    public function edit(int $userId, bool $asText = true): Response
    {
        if ($asText) {
            return Response::text('user_id ' . $userId);
        }
        return Response::json(['user_id' => $userId]);
    }

    #[Route('POST', '/profile/update')]
    public function update(Request $request): Response
    {
        return Response::text('Updated ' . $request->input('name'));
    }
}
