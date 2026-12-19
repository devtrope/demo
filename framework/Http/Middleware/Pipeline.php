<?php

declare(strict_types=1);

namespace Ludens\Http\Middleware;

use Closure;
use Ludens\Container\Container;
use Ludens\Http\Exception\MiddlewareException;
use Ludens\Http\Request;
use Ludens\Http\Response;

/**
 * Represents a pipeline of middleware being executed one by one before returning
 * the Response
 */
final class Pipeline
{
    public function __construct(private Container $container)
    {}

    /**
     * @param Request $request
     * @param list<string> $middleware
     * @param Closure $destination
     * @return Response
     */
    public function run(Request $request, array $middleware, Closure $destination): Response
    {
        $next = array_reduce(array_reverse($middleware), fn (Closure $next, string $middleware) => fn (Request $r) => $this->resolve($middleware)->process($r, $next), $destination);
        return $next($request);
    }

    /**
     * @param string $class
     * @throws MiddlewareException
     * @return Middleware
     */
    private function resolve(string $class): Middleware
    {
        $instance = $this->container->get($class);
        if (!$instance instanceof Middleware) {
            throw new MiddlewareException(\sprintf("%s should implement the Middleware interface", $class));
        }
        return $instance;
    }
}
