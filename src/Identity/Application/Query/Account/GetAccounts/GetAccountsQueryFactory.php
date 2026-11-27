<?php
namespace App\Identity\Application\Query\Account\GetAccounts;

readonly class GetAccountsQueryFactory
{
    public function createFromDto(GetAccountsQueryDto $dto): GetAccountsQuery
    {
        return new GetAccountsQuery(
            $dto->page->offset,
            $dto->page->limit
        );
    }
}
