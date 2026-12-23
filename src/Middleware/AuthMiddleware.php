<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Service\AuthService;
use App\Service\FlashService;
use Closure;
use Ludens\Http\Middleware\Middleware;
use Ludens\Http\Request;
use Ludens\Http\Response;

final class AuthMiddleware implements Middleware
{
    public function __construct(private AuthService $auth, private FlashService $flash)
    {
    }

    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        if (null === $this->auth->user()) {
            $this->flash->error('Vous devez être connecté pour accéder à cette page.');
            return Response::text('')->setStatus(302)->setHeader('Location', '/connexion');
        }
        return $next($request);
    }
}
