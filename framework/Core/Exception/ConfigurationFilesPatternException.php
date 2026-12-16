<?php

declare(strict_types=1);

namespace Ludens\Core\Exception;

use Throwable;

final class ConfigurationFilesPatternException extends ConfigurationException
{
    public function __construct(string $message = "", int $code = 0, Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
