<?php

declare(strict_types=1);

namespace Ludens\Http;

use Ludens\Http\Exception\ResponseAlreadySentException;
use Ludens\Http\Normalizer;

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
     * @var array<string, string> $headers
     */
    private array $headers = [];

    /**
     * @var bool $hasBeenSent
     */
    private bool $hasBeenSent = false;

    /**
     * @param string $body
     * @throws ResponseAlreadySentException
     * @return Response
     */
    public function setBody(string $body): Response
    {
        if ($this->hasBeenSent) {
            throw new ResponseAlreadySentException;
        }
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

    /**
     * @param int $status
     * @throws ResponseAlreadySentException
     * @return Response
     */
    public function setStatus(int $status): Response
    {
        if ($this->hasBeenSent) {
            throw new ResponseAlreadySentException;
        }
        $this->status = $status;
        return $this;
    }

    /**
     * @param string $name
     * @param string $value
     * @throws ResponseAlreadySentException
     * @return Response
     */
    public function setHeader(string $name, string $value): Response
    {
        if ($this->hasBeenSent) {
            throw new ResponseAlreadySentException;
        }
        $this->headers[$name] = $value;
        return $this;
    }

    /**
     * @throws ResponseAlreadySentException
     * @return Response
     */
    public function send(): Response
    {
        if ($this->hasBeenSent) {
            throw new ResponseAlreadySentException;
        }

        /**
         * There's some cases where the headers will be sent because the output is greater than what the outfput_buffering
         * can store, for example with a var_dump of a huge array, so to avoid the warning from PHP we modify the headers
         * only if they are not sent already
         */
        if (false === headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                header("{$name}: {$value}");
            }
        }

        echo $this->body;
        $this->hasBeenSent = true;
        return $this;
    }

    /**
     * @param string $text
     * @return Response
     */
    public static function text(string $text): Response
    {
        return new self()->setBody($text)->setHeader('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * @param string $template
     * @param array<string, mixed> $data
     * @return Response
     */
    public static function view(string $template, array $data = []): Response
    {
        return new self()->setTemplate($template)->setData($data)->setHeader('Content-Type', 'text/html; charset=UTF-8');
    }

    /**
     * @param mixed $data
     * @return Response
     */
    public static function json(mixed $data): Response
    {
        return new self()->setBody(json_encode(Normalizer::normalize($data), JSON_THROW_ON_ERROR))->setHeader('Content-Type', 'application/json');
    }

    public static function redirect(string $location): Response
    {
        return new self()->setBody('')->setStatus(302)->setHeader('location', $location);
    }
}
