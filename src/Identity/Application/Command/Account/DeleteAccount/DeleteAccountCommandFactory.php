<?php
namespace App\Identity\Application\Command\Account\DeleteAccount;

readonly class DeleteAccountCommandFactory
{
    public function __construct()
    {}

    public function createFromDto(DeleteAccountRouteDto $dto): DeleteAccountCommand
    {
        return new DeleteAccountCommand($dto->id);
    }
}
