<?php
namespace App\Identity\Domain\Exceptions;

use App\Shared\Domain\Exceptions\EntityNotFoundException;
use Throwable;

final class AccountNotFoundException extends EntityNotFoundException
{
    public function __construct(readonly string $requiredId, readonly ?Throwable $previous = null)
    {
        parent::__construct(
            sprintf('Account with id "%s" not found', $requiredId),
            0,
            $this->previous
        );
    }
}
