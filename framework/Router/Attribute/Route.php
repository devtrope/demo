<?php

declare(strict_types=1);

namespace Ludens\Router\Attribute;

#[\Attribute(\Attribute::TARGET_METHOD)]
final class Route
{
    /**
     * @param string[] $methods
     */
    public function __construct(
        private string $path,
        private array $methods = ['GET']
    ) {}

    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @return string[]
     */
    public function getMethods(): array
    {
        return $this->methods;
    }
}
