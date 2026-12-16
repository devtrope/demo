<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Container\Container;
use Ludens\Http\Exception\HttpException;
use Ludens\Http\Request;
use Ludens\Http\Response;
use Ludens\Routing\Matching\Dispatcher;
use Ludens\Routing\Registration\RoutesRegistrar;
use Ludens\View\ViewRenderer;

/**
 * Entry point of the framework, it's a dependency injection container that orchestrates
 * the handling of a request.
 */
final class Application extends Container
{
    /**
     * @param Configuration $configuration
     */
    public function __construct(Configuration $configuration)
    {
        $this->set(self::class, $this);
        $this->set(Configuration::class, $configuration);
        $this->set(Container::class, $this);
    }

    /**
     * @return Application
     */
    public function loadErrorHandling(): Application
    {
        $whoops = new \Whoops\Run;
        $whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
        $whoops->register();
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

        try {
            $response = $dispatcher->dispatch($request, $routes);
        } catch (HttpException $e) {
            $response = Response::view('errors.' . $e->status, ['message' => $e->getMessage()])->setStatus($e->status);
        }

        $template = $response->template;
        if (null !== $template) {
            /**
             * @var ViewRenderer $renderer
             */
            $renderer = $this->get(ViewRenderer::class);
            $response = $renderer->render($response);
        }
        return $response;
    }
}
