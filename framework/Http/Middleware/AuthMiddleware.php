<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Closure;
use Ludens\Http\Request;
use Ludens\Http\Response;

final class AuthMiddleware implements Middleware
{
    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        return $next($request)->setHeader('Content-Type', 'application/json');
    }
}
