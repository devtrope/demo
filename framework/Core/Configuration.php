<?php

declare(strict_types=1);

namespace Ludens\Core;

final class Configuration
{
    /**
     * @param array<string, string> $configuration
     */
    public function __construct(private array $configuration)
    {}

    public function get(string $key, ?string $default = null): ?string
    {
        if (false === isset($this->configuration[$key])) {
            return $default;
        }
        return $this->configuration[$key];
    }
}
