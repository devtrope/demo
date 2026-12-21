<?php

declare(strict_types=1);

namespace Ludens\Routing\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
final readonly class Route
{
    /**
     * @param string $method
     * @param null|string $path
     * @param null|string $name
     */
    public function __construct(public string $method = 'GET', public ?string $path = null, public ?string $name = null)
    {}
}
