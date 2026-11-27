<?php
namespace App\Identity\Application\Query\Account\GetAccount;

use App\Identity\Application\Query\Account\AccountDto;

final readonly class GetAccountResponse
{
    public function __construct(public ?AccountDto $accountDto)
    {}
}
