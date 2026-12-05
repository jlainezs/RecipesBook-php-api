<?php
namespace App\Identity\Domain\Exceptions;

use InvalidArgumentException;
use Throwable;

class MemberNotBelongToAccountException extends InvalidArgumentException
{
    public function __construct(readonly ?Throwable $previous = null)
    {
        parent::__construct("AccountMember does not belong to this account", 0, $previous);
    }
}
