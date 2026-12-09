<?php

declare(strict_types=1);

namespace Ludens\Attributes;

use Attribute;

#[Attribute]
final class Route
{
    public function __construct(public readonly string $method, public readonly string $path)
    {}
}
