<?php
namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

class OwnerMemberAlreadyExistsException extends InvalidArgumentException
{
    public function __construct(readonly ?Throwable $previous = null)
    {
        parent::__construct("Account already has an owner", 0, $previous);
    }
}
