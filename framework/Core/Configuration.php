<?php

declare(strict_types=1);

namespace Ludens\Core;

/**
 * Give access to the configuration informations through the framework
 */
final class Configuration
{
    /**
     * @param array<string, string> $values
     * @param string $path
     */
    public function __construct(private array $values, private string $path)
    {}

    /**
     * @param string $key
     * @param null|string $default
     * @return null|string
     */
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

    /**
     * @param string $key
     * @return string
     */
    public function path(string $key): string
    {
        return $this->path . '/' . trim((string) $this->get($key), '/') . '/';
    }
}
