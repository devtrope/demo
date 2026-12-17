<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Closure;
use Ludens\Http\Request;
use Ludens\Http\Response;

interface Middleware
{
    /**
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function process(Request $request, Closure $next): Response;
}
