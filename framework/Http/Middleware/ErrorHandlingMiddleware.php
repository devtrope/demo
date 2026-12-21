<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Ludens\Http\Exception\MethodNotAllowedException;
use Ludens\Http\Request;
use Closure;
use Ludens\Http\Exception\HttpException;
use Ludens\Http\Response;

/**
 * Return a specific error page when a HTTP exception is catched
 */
final class ErrorHandlingMiddleware implements Middleware
{
    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        try {
            return $next($request);
        } catch (HttpException $e) {
            $response = Response::view('errors.' . $e->status, ['message' => $e->getMessage()])->setStatus($e->status);
            if ($e instanceof MethodNotAllowedException) {
                $response->setHeader('Allow', implode(', ', $e->allowed));
            }
            return $response;
        }
    }
}
