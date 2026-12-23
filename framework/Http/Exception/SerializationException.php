<?php

declare(strict_types=1);

namespace Ludens\Http\Exception;

use LogicException;
use Ludens\Exception\LudensException;

final class SerializationException extends LogicException implements LudensException
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }
}
