<?php

declare(strict_types=1);

namespace Ludens\Core;

use Dotenv\Dotenv;
use Ludens\Container\Container;
use Ludens\Http\Middleware\ErrorHandlingMiddleware;
use Ludens\Http\Middleware\MaintenanceMiddleware;
use Ludens\Http\Middleware\Pipeline;
use Ludens\Http\Middleware\ResponseRendererMiddleware;
use Ludens\Http\Middleware\SecurityHeadersMiddleware;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Matching\Dispatcher;
use Ludens\Routing\Registration\RoutesRegistrar;
use Ludens\View\ViewRenderer;
use Throwable;

/**
 * Entry point of the framework, it's a dependency injection container that orchestrates
 * the handling of a request
 */
final class Application extends Container
{
    /**
     * List of the middleware used in the framework
     * @var list<string>
     */
    private const array CORE_MIDDLEWARE = [
        SecurityHeadersMiddleware::class,
        ResponseRendererMiddleware::class,
        ErrorHandlingMiddleware::class,
        MaintenanceMiddleware::class,
    ];

    /**
     * @param Configuration $configuration
     */
    private function __construct(private Configuration $configuration)
    {
        $this->set(self::class, $this);
        $this->set(Configuration::class, $this->configuration);
        $this->set(Container::class, $this);
    }

    /**
     * @param string $basePath
     * @return Application
     */
    public static function boot(string $basePath): Application
    {
        $dotenv = Dotenv::createUnsafeImmutable($basePath);
        $dotenv->load();
        $configuration = (new ConfigurationLoader())->load($basePath);
        return new self($configuration)->loadErrorHandling();
    }

    /**
     * @return Application
     */
    private function loadErrorHandling(): Application
    {
        if ('local' === $this->configuration->get('app.env')) {
            $whoops = new \Whoops\Run;
            $whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
            $whoops->register();
            return $this;
        }

        /**
         * We don't want to let PHP print errors to visitors so we log them instead
         */
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');

        return $this;
    }

    /**
     * @param Request $request
     * @return Response
     */
    public function run(Request $request): Response
    {
        /**
         * @var RoutesRegistrar $registrar
         */
        $registrar = $this->get(RoutesRegistrar::class);
        $routes = $registrar->register();

        /**
         * @var Dispatcher $dispatcher
         */
        $dispatcher = $this->get(Dispatcher::class);

        /**
         * @var Pipeline $pipeline
         */
        $pipeline = $this->get(Pipeline::class);

        try {
            return $pipeline->run($request, [...self::CORE_MIDDLEWARE, ...$this->configuration->getList('http.middleware')], fn (Request $r) => $dispatcher->dispatch($r, $routes));
        } catch (Throwable $e) {
            if ('local' === $this->configuration->get('app.env')) {
                throw $e;
            }
            error_log((string) $e);
            return $this->internalServerError();
        }
    }

    /**
     * @return list<string>
     */
    public static function getCoreMiddleware(): array
    {
        return self::CORE_MIDDLEWARE;
    }

    /**
     * @return Response
     */
    private function internalServerError(): Response
    {
        /**
         * @var ViewRenderer $renderer
         */
        $renderer = $this->get(ViewRenderer::class);
        return $renderer->render(Response::view('errors.500')->setStatus(500));
    }
}
