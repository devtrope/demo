<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

final readonly class ControllerDescriptor
{
    public function __construct(public string $class, public string $name)
    {}

    public static function fromFile(string $file, string $namespace, string $directory): ControllerDescriptor
    {
        $shortName = str_replace($directory, '', trim($file, '.php'));
        return new self(rtrim($namespace, '\\') . '\\' . str_replace('/', '\\', $shortName), mb_strtolower(preg_replace('/Controller$/', '', $shortName)));
    }
}
