<?php
namespace App\Identity\Application\Command\Account\CreateAccount;

readonly class CreateAccountCommandFactory
{
    public function __construct()
    {}

    public function createFromDto(CreateAccountDto $dto): CreateAccountCommand
    {
        return new CreateAccountCommand(
            $dto->id,
            $dto->name,
            $dto->description
        );
    }
}
