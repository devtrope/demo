<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use Ludens\Container\Container;
use Ludens\Http\Response;
use Ludens\Routing\Attribute\Route;

final class UserController
{
    /**
     * @param Container $container
     */
    public function __construct(private Container $container)
    {}

    #[Route('GET', '/users')]
    public function index(): Response
    {
        /** @var User $user */
        $user = $this->container->get(User::class);
        return Response::json($user->getAll());
    }
}
