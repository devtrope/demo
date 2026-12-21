<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Ludens\Http\Request;
use Closure;
use Ludens\Core\Configuration;
use Ludens\Http\Exception\ServiceUnavailableException;
use Ludens\Http\Response;

/**
 * Handle the response the server has to send when the maintenance mode is enabled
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
