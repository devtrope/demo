<?php

declare(strict_types=1);

namespace Ludens\Routing\Matching;

final readonly class RoutePattern
{
    /**
     * @param list<array<string, string>|string> $segments
     * @param array<string, string> $types
     */
    private function __construct(private array $segments, private array $types)
    {}
    
    /**
     * @param string $path
     * @return RoutePattern
     */
    public static function parse(string $path): RoutePattern
    {
        $segments = $types = [];
        foreach (explode('/', trim($path, '/')) as $part) {
            if (str_starts_with($part, '{')) {
                $partTypedValue = explode(':', trim(trim($part, '}'), '{'));
                $segments[] = ['name' => $partTypedValue[0]];
                $type = 'string';
                if (isset($partTypedValue[1])) {
                    $type = $partTypedValue[1];
                }
                $types[$partTypedValue[0]] = $type;
                continue;
            }
            $segments[] = $part;
        }
        return new self($segments, $types);
    }

    /**
     * @param string $path
     * @return array<string, array{type: string, value: string}>|null
     */
    public function match(string $path): ?array
    {
        $parts = explode('/', trim($path, '/'));
        if (\count($this->segments) !== \count($parts)) {
            return null;
        }

        $parameters = [];
        foreach ($this->segments as $index => $segment) {
            if (false === \is_array($segment) && $segment !== $parts[$index]) {
                return null;
            }

            if (\is_array(($segment))) {
                $value = $parts[$index];
                /**
                 * We want to avoid sequences with percents in the value provided to the method called
                 * so we decode the value before giving it the the method
                 */
                if ('string' === $this->types[$segment['name']]) {
                    $value = rawurldecode($value);
                }
                $parameters[$segment['name']] = ['type' => $this->types[$segment['name']], 'value' => rawurldecode($value)];
            }
        }
        return $parameters;
    }
}
