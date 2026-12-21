<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Ludens\Http\Exception\MethodNotAllowedException;
use Ludens\Http\Request;
use Closure;
use Ludens\Core\Configuration;
use Ludens\Http\Exception\HttpException;
use Ludens\Http\Exception\ServiceUnavailableException;
use Ludens\Http\Response;

/**
 * Return a specific error page when a HTTP exception is catched
 */
final class MaintenanceMiddleware implements Middleware
{
    /**
     * @param Configuration $configuration
     */
    public function __construct(private Configuration $configuration)
    {}

    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        if (false === $this->configuration->get('app.maintenance')) {
            return $next($request);
        }
        throw new ServiceUnavailableException;
    }
}
