<?php
namespace App\Identity\Application\Query\Account\GetAccounts;

use App\Identity\Application\Query\Account\AccountDto;

final readonly class GetAccountsQueryResponse
{
    public function __construct(
        /**
         * @var AccountDto[]
         */
        public array $items
    ){}
}
