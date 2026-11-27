<?php
namespace App\Identity\Application\Command\Account\DeleteAccount;

use App\Shared\Application\Security\IsAuthorized;
use App\Shared\Application\Security\SecurityRole;

#[IsAuthorized(SecurityRole::MANAGER)]
class DeleteAccountCommand
{
    public function __construct(
        public string $id
    ){}
}
