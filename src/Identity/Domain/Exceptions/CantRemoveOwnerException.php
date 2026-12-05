<?php
namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

class CantRemoveOwnerException extends InvalidArgumentException
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct("Can't remove account owner", 0, $previous);
    }
}
