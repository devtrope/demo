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
        /**
         * We already know that the template isn't null here, but PHPStan is an anxious little thing,
         * so this PHPDoc is just there to reassure it.
         * @var string $template
         */
        $template = $response->template;
        return $response->setBody($twig->render($this->getTemplatePath($template), $response->data));
    }

    /**
     * @param string $template
     * @return string
     */
    private function getTemplatePath(string $template): string
    {
        if (stripos($template, '.')) {
            $template = str_replace('.', '/', $template);
        }
        return "{$template}.html.twig";
    }
}
