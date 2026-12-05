<?php

namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

class CantDegradeOwnerException extends InvalidArgumentException
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct("Owner cannot be degraded", 0, $previous);
    }
}
