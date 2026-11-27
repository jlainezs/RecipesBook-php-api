<?php
namespace App\Identity\Application\Query\Account\GetAccount;

readonly class GetAccountQueryFactory
{
    public function __construct()
    {}

    public function createFromDto(GetAccountDto $dto): GetAccountQuery
    {
        return new GetAccountQuery($dto->id);
    }
}
