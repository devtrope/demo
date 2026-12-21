<?php

declare(strict_types=1);

namespace Ludens\Http\Exception;

final class MethodNotAllowedException extends HttpException
{
    /**
     * @param list<string> $allowed
     * @param string $message
     */
    public function __construct(public array $allowed, string $message = "Method not allowed")
    {
        parent::__construct(405, $message);
    }
}
