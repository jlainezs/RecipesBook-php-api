<?php
namespace App\Identity\Application\Query\Account\GetAccount;

use App\Identity\Application\Query\Account\AccountDto;
use App\Identity\Domain\Exceptions\AccountNotFoundException;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetAccountQueryHandler
{
    public function __construct(private AccountRepositoryInterface $repository)
    {}

    /**
     * @throws EmptyIdNotAllowedException
     * @throws AccountNotFoundException
     */
    public function __invoke(GetAccountQuery $query): GetAccountResponse
    {
        $account = $this->repository->findOne(new AggregateRootId($query->id));

        if ($account)
        {
            return new GetAccountResponse(AccountDto::fromDomain($account));
        }

        throw new AccountNotFoundException($query->id);
    }

}
