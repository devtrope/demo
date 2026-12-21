<?php

declare(strict_types=1);

namespace Ludens\Core;

use Ludens\Core\Exception\ConfigurationException;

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
     * @return mixed
     */
    private function find(string $key): mixed
    {
        $value = $this->values;
        foreach (explode('.', $key) as $part) {
            if (false === \is_array($value) || false === \array_key_exists($part, $value)) {
                return null;
            }
            $value = $value[$part];
        }
        return $value;
    }

    /**
     * @param string $key
     * @param null|string $default
     * @return null|string|bool
     */
    public function get(string $key, ?string $default = null): null|string|bool
    {
        $value = $this->find($key);
        if (false === \is_string($value) && false === \is_bool($value)) {
            return $default;
        }
        return $value;
    }

    /**
     * @param string $key
     * @return list<string>
     */
    public function getList(string $key): array
    {
        $value = $this->find($key);
        if (false === \is_array($value) || false === array_is_list($value)) {
            return [];
        }
        return array_values(array_filter($value, \is_string(...)));
    }

    /**
     * @param string $key
     * @return string
     */
    public function path(string $key): string
    {
        if (false === \is_string($this->get($key))) {
            throw new ConfigurationException(\sprintf("The configuration key should return a string, %s returned", get_debug_type($this->get($key))));
        }
        return $this->path . '/' . trim($this->get($key), '/') . '/';
    }
}
