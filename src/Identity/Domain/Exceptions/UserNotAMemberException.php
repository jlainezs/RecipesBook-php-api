<?php

namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

class UserNotAMemberException extends InvalidArgumentException
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct("User is not a member of this account", 0, $previous);
    }
}
