<?php
namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

class UserIsAlreadyAMemberException extends InvalidArgumentException
{
    public function __construct(readonly ?Throwable $previous = null)
    {
        parent::__construct("User is already a member of this account", 0, $previous);
    }
}
