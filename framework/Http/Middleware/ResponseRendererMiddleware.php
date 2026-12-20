<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Ludens\Http\Request;
use Closure;
use Ludens\Http\Response;
use Ludens\View\ViewRenderer;

/**
 * Render a response based on the informations stored in it
 */
final class ResponseRendererMiddleware implements Middleware
{
    public function __construct(private ViewRenderer $renderer)
    {}

    /**
     * @inheritDoc
     */
    public function process(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (null === $response->template) {
            return $response;
        }
        return $this->renderer->render($response);
    }
}
