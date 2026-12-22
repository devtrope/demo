<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use Ludens\Database\QueryBuilder;
use Ludens\Http\Request;
use Ludens\Routing\Attribute\Route;
use Ludens\Http\Response;

class ProfileController
{
    public function __construct(private QueryBuilder $builder)
    {}

    public function index(): Response
    {
        return Response::text('This is the profile page');
    }

    public function edit(int $userId = 1): Response
    {
        $user = $this->builder->from(User::class)->where('id = :id')->setParameter('id', $userId)->findOrFail();
        return Response::json(['name' => $user->getName()]);
    }

    #[Route('POST', '/profile/update')]
    public function update(Request $request): Response
    {
        return Response::text('Updated ' . $request->input('name'));
    }
}
