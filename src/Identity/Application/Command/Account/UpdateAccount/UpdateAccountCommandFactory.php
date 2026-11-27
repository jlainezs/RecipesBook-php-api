<?php
namespace App\Identity\Application\Command\Account\UpdateAccount;

readonly class UpdateAccountCommandFactory
{
    public function __construct()
    {}

    public function createFromRequest(UpdateAccountRouteDto $dto): UpdateAccountCommand
    {
        return new UpdateAccountCommand(
            id: $dto->id,
            name: $dto->name,
            description: $dto->description,
        );
    }
}
