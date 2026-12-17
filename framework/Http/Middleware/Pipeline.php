<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Closure;
use Ludens\Http\Request;
use Ludens\Http\Response;

/**
 * Represents a pipeline of middleware being executed one by one before returning
 * the Response
 */
final class Pipeline
{
    /**
     * @param Request $request
     * @param list<Middleware> $middleware
     * @param Closure $destination
     * @return Response
     */
    public function run(Request $request, array $middleware, Closure $destination): Response
    {
        $next = array_reduce($middleware, fn (Closure $next, Middleware $middleware) => fn (Request $r) => $middleware->process($r, $next), $destination);
        return $next($request);
    }
}
