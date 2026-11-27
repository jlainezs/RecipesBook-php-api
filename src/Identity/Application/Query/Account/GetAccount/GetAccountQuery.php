<?php
namespace App\Identity\Application\Query\Account\GetAccount;

use App\Shared\Application\Security\IsAuthorized;
use App\Shared\Application\Security\SecurityRole;

#[IsAuthorized(SecurityRole::USER)]
readonly final class GetAccountQuery
{
    public function __construct(
        public string $id
    ){}
}
