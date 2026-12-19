<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Ludens\Http\Request;
use Closure;
use Ludens\Http\Response;

/**
 * Add securitiy headers to every Response
 */
final class SecurityHeadersMiddleware implements Middleware
{
    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        return $next($request)->setHeader('X-Content-Type-Options', 'nosniff')->setHeader('X-Frame-Options', 'SAMEORIGIN')->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
