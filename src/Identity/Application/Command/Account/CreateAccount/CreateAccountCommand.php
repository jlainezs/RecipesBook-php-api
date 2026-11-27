<?php
namespace App\Identity\Application\Command\Account\CreateAccount;

use App\Shared\Application\Security\IsAuthorized;
use App\Shared\Application\Security\SecurityRole;

#[IsAuthorized(SecurityRole::USER)]
readonly final class CreateAccountCommand
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $description = null
    ){}
}
