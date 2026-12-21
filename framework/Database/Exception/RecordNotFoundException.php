<?php

declare(strict_types=1);

namespace Ludens\Database\Exception;

use LogicException;
use Ludens\Exception\LudensException;
use Throwable;

final class RecordNotFoundException extends LogicException implements LudensException
{
    public function __construct(string $message = "", int $code = 0, Throwable|null $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
