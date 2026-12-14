<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

use UnexpectedValueException;

final readonly class ControllerDescriptor
{
    public function __construct(public string $class, public string $name)
    {}

    public static function fromFile(string $file, string $namespace, string $directory): ControllerDescriptor
    {
        $shortName = str_replace($directory, '', trim($file, '.php'));
        $baseName = preg_replace('/Controller$/', '', $shortName);
        if (false === \is_string($baseName)) {
            throw new UnexpectedValueException(\sprintf(
                "Could not retrieve base name of controller %s, string expected, %s given",
                $shortName,
                get_debug_type($baseName)
            ));
        }
        return new self(rtrim($namespace, '\\') . '\\' . str_replace('/', '\\', $shortName), mb_strtolower($baseName));
    }
}
