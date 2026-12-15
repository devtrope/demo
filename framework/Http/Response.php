<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Response
{
    private string $body;
    public ?string $template = null;

    public function setBody(string $body): Response
    {
        $this->body = $body;
        return $this;
    }

    public function setTemplate(string $template): Response
    {
        $this->template = $template;
        return $this;
    }

    public function send(): Response
    {
        echo $this->body;
        return $this;
    }

    public static function text(string $text): Response
    {
        return new self()->setBody($text);
    }

    public static function view(string $template): Response
    {
        return new self()->setTemplate($template);
    }
}
