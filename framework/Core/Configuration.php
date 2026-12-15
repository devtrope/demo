<?php

declare(strict_types=1);

namespace Ludens\Core;

final class Configuration
{
    /**
     * @param array<string, string> $values
     * @param string $path
     */
    public function __construct(private array $values, private string $path)
    {}

    public function get(string $key, ?string $default = null): ?string
    {
        $value = $this->values;
        foreach (explode('.', $key) as $part) {
            if (false === \is_array($value) || false === \array_key_exists($part, $value)) {
                return $default;
            }
            $value = $value[$part];
        }
        return $value;
    }

    public function path(string $key): string
    {
        return $this->path . '/' . trim((string) $this->get($key), '/') . '/';
    } 
}
