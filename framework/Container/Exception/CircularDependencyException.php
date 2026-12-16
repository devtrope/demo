<?php

declare(strict_types=1);

namespace Ludens\Container\Exception;

use Throwable;

final class CircularDependencyException extends ContainerException
{
    public function __construct(string $message = "", int $code = 0, Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
