<?php
namespace App\Identity\Application\Command\Account\UpdateAccount;

use App\Shared\Application\Security\IsAuthorized;
use App\Shared\Application\Security\SecurityRole;

#[IsAuthorized(SecurityRole::MANAGER)]
final readonly class UpdateAccountCommand
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $description = null
    ){}
}
