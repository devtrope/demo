<?php

declare(strict_types=1);

namespace Ludens\Http\Exception;

use Ludens\Exception\LudensException;
use RuntimeException;

class HttpException extends RuntimeException implements LudensException
{
    public function __construct(public readonly int $status, string $message = '')
    {
        parent::__construct($message, $status);
    }
}
