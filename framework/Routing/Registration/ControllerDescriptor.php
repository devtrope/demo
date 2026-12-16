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
     * @param null|string $namespace
     * @param null|string $directory
     * @throws RoutingException
     * @return ControllerDescriptor
     */
    public static function fromFile(string $file, ?string $namespace, ?string $directory): ControllerDescriptor
    {
        if (null === $namespace || null === $directory) {
            throw new RoutingException(\sprintf(
                "Can't extract informations from controller as all data are not provided, expected namespace and directory, got '%s' and '%s'",
                $namespace,
                $directory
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
