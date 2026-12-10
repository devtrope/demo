<?php

declare(strict_types=1);

namespace Ludens\Http\Exception;

use Exception;
use Throwable;

final class NotFoundException extends Exception
{
    public function __construct(string $message = "", int $code = 0, Throwable|null $previous = null)
    {
        return parent::__construct($message, $code, $previous);
    }
}
