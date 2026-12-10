<?php

declare(strict_types=1);

namespace Ludens\Routing\Registration;

final readonly class ControllerDescriptor
{
    public function __construct(public string $class, public string $name)
    {}

    public static function fromFile(string $file, string $namespace): ControllerDescriptor
    {
        $shortName = basename($file, '.php');
        return new self(rtrim($namespace, '\\') . '\\' . $shortName, mb_strtolower(preg_replace('/Controller$/', '', $shortName)));
    }
}
