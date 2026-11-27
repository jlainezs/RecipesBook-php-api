<?php
namespace App\Identity\Application\Query\Account\GetAccounts;

use App\Identity\Application\Query\Account\AccountDto;
use App\Identity\Application\Service\AccountItemsPager;
use App\Identity\Domain\Model\Account;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetAccountsQueryHandler
{
    public function __construct(private AccountItemsPager $list)
    {}

    public function __invoke(GetAccountsQuery $query): GetAccountsQueryResponse
    {
        $itemsDto = array_map(
            fn(Account $account) => AccountDto::fromDomain($account),
            $this->list->items($query->offset, $query->limit)
        );

        return new GetAccountsQueryResponse($itemsDto);
    }
}
