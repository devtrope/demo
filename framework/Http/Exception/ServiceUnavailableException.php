<?php

declare(strict_types=1);

namespace Ludens\Http\Exception;

final class ServiceUnavailableException extends HttpException
{
    public function __construct(string $message = "Service unavailable")
    {
        parent::__construct(503, $message);
    }
}
