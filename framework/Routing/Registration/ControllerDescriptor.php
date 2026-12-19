<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use Ludens\Routing\Exception\RoutingException;

final readonly class ControllerDescriptor
{
    /**
     * @param string $class
     * @param string $name
     */
    public function __construct(public string $class, public string $name)
    {}

    /**
     * @param string $file
     * @param null|string|list<string> $namespace
     * @param null|string|list<string> $directory
     * @throws RoutingException
     * @return ControllerDescriptor
     */
    public static function fromFile(string $file, null|string|array $namespace, null|string|array $directory): ControllerDescriptor
    {
        if (false === \is_string($namespace) || false === \is_string($directory)) {
            throw new RoutingException(\sprintf(
                "Can't extract informations from controller, string and string expected, %s and %s given",
                get_debug_type($namespace),
                get_debug_type($directory)
            ));
        }
        $shortName = str_replace($directory, '', trim($file, '.php'));
        $baseName = preg_replace('/Controller$/', '', $shortName);
        if (false === \is_string($baseName)) {
            throw new RoutingException(\sprintf(
                "Could not retrieve base name of controller %s, string expected, %s given",
                $shortName,
                get_debug_type($baseName)
            ));
        }
        return new self(rtrim($namespace, '\\') . '\\' . str_replace('/', '\\', $shortName), mb_strtolower($baseName));
    }
}
