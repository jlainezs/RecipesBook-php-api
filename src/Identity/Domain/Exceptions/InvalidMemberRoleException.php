<?php

namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

class InvalidMemberRoleException extends InvalidArgumentException
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct("Invalid member role", 0, $previous);
    }
}
