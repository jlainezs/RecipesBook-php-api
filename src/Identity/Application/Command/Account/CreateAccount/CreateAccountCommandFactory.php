<?php
namespace App\Identity\Application\Command\Account\CreateAccount;

use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;

readonly class CreateAccountCommandFactory
{
    public function __construct()
    {}

    /**
     * @throws EmptyIdNotAllowedException
     */
    public function createFromDto(CreateAccountDto $dto): CreateAccountCommand
    {
        return new CreateAccountCommand(
            AggregateRootId::generateId()->toString(),
            $dto->name,
            $dto->description
        );
    }
}
