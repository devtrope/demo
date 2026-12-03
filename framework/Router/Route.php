<?php

declare(strict_types=1);

namespace Ludens\Router;

final class Route
{
    public function __construct(
        private string $method,
        private string $path,
        private string $controller,
        private string $action
    ) {}

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getController(): string
    {
        return $this->controller;
    }

    public function getAction(): string
    {
        return $this->action;
    }
}
