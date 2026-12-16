<?php

declare(strict_types=1);

namespace Ludens\Http\Exception;

use LogicException;
use Ludens\Exception\LudensException;

final class ResponseAlreadySentException extends LogicException implements LudensException
{
    public function __construct(string $message = "The response has already been sent")
    {
        parent::__construct($message);
    }
}
