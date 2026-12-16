<?php

declare(strict_types=1);

namespace Ludens\Http;

final class Response
{
    /**
     * @var string $body
     */
    private string $body;

    /**
     * @var string|null $template
     */
    public ?string $template = null;

    /**
     * @var int $status
     */
    private int $status = 200;

    /**
     * @var array<string, mixed> $data
     */
    public array $data = [];

    /**
     * @param string $body
     * @return Response
     */
    public function setBody(string $body): Response
    {
        $this->body = $body;
        return $this;
    }

    /**
     * @param string $template
     * @return Response
     */
    public function setTemplate(string $template): Response
    {
        $this->template = $template;
        return $this;
    }

    /**
     * @param array<string, mixed> $data
     * @return Response
     */
    public function setData(array $data): Response
    {
        $this->data = $data;
        return $this;
    }

    public function setStatus(int $status): Response
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @return Response
     */
    public function send(): Response
    {
        http_response_code($this->status);
        echo $this->body;
        return $this;
    }

    /**
     * @param string $text
     * @return Response
     */
    public static function text(string $text): Response
    {
        return new self()->setBody($text);
    }

    /**
     * @param string $template
     * @param array<string, mixed> $data
     * @return Response
     */
    public static function view(string $template, array $data = []): Response
    {
        return new self()->setTemplate($template)->setData($data);
    }
}
