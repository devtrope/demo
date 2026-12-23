<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Service\CsrfService;
use Closure;
use Ludens\Http\Exception\HttpException;
use Ludens\Http\Middleware\Middleware;
use Ludens\Http\Request;
use Ludens\Http\Response;

final class CsrfMiddleware implements Middleware
{
    private const array SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    public function __construct(private CsrfService $csrf)
    {
    }

    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        if (!\in_array($request->method, self::SAFE_METHODS, true)) {
            $token = $request->input('_token');
            if (!is_string($token) && isset($_SERVER['HTTP_X_CSRF_TOKEN']) && is_string($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
            }
            if (!is_string($token) || !$this->csrf->validate($token)) {
                throw new HttpException(403, 'Session expirée, veuillez recharger la page et réessayer.');
            }
        }
        return $next($request);
    }
}
