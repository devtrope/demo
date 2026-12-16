<?php

declare(strict_types=1);

namespace Ludens\Container\Exception;

use LogicException;
use Ludens\Exception\LudensException;

class ContainerException extends LogicException implements LudensException {}
