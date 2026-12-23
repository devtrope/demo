<?php

declare(strict_types=1);

namespace Ludens\ORM\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Hidden
{
    public function __construct() {}
}
