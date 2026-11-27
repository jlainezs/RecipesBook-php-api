<?php
namespace App\Identity\Application\Query\Account\GetAccounts;

use App\Shared\Application\Query\PaginatedList\PaginatedListQuery;
use App\Shared\Application\Security\IsAuthorized;
use App\Shared\Application\Security\SecurityRole;

#[IsAuthorized(SecurityRole::USER)]
readonly class GetAccountsQuery extends PaginatedListQuery
{}
