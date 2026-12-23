<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use App\Repository\UserRepository;
use Ludens\Http\Request;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

class ProfileController
{
    public function index(): Response
    {
        return Response::text('This is the profile page');
    }

    public function edit(User $user, UserRepository $userRepository): Response
    {
        $user->setActive(true);
        $userRepository->save($user);
        return Response::json($userRepository->findOrFail($user->getId()));
    }

    #[Route('POST', '/profile/update')]
    public function update(Request $request): Response
    {
        return Response::text('Updated ' . $request->input('name'));
    }
}
