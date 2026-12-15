<?php

declare(strict_types=1);

namespace Ludens\View;

use Exception;
use Ludens\Core\Configuration;
use Ludens\Http\Response;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

final class ViewRenderer
{
    /**
     * @param Configuration $config
     */
    public function __construct(private Configuration $config)
    {}

    /**
     * @param Response $response
     * @return Response
     */
    public function render(Response $response): Response
    {
        $templatesDirectory = $this->config->get('templatesDirectory');
        if (null === $templatesDirectory) {
            throw new Exception("No templates directory provided in the configuration");
        }
        $loader = new FilesystemLoader($templatesDirectory);
        $twig = new Environment($loader);
        return $response->setBody($twig->render($response->template . '.html.twig', $response->data));
    }
}
