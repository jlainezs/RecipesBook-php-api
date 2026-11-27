<?php
namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

final class AccountEmptyNameException extends InvalidArgumentException
{
    public function __construct(readonly ?Throwable $previous = null)
    {
        parent::__construct("Account name is empty", 0, $previous);
    }
}
