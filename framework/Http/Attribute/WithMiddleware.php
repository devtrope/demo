<?php

declare(strict_types=1);

namespace Ludens\Http\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
final class WithMiddleware
{
    /**
     * @param string $middleware
     */
    public function __construct(public string $middleware)
    {}
}
