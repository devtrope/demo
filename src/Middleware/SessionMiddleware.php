<?php

declare(strict_types=1);

namespace App\Middleware;

use Closure;
use Ludens\Http\Middleware\Middleware;
use Ludens\Http\Request;
use Ludens\Http\Response;

final class SessionMiddleware implements Middleware
{
    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        if (PHP_SESSION_ACTIVE !== session_status()) {
            session_start();
        }
        return $next($request);
    }
}
