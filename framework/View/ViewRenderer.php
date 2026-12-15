<?php

declare(strict_types=1);

namespace Ludens\View;

use Ludens\Core\Configuration;
use Ludens\Http\Response;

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
        $file = $this->config->get('templatesDirectory') . $response->template . '.php';
        extract($response->data);
        ob_start();
        require $file;
        $content = (string) ob_get_clean();
        return $response->setBody($content);
    }
}
