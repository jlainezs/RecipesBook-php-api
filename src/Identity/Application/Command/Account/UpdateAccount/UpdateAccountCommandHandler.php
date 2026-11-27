<?php
namespace App\Identity\Application\Command\Account\UpdateAccount;

use App\Identity\Domain\Exceptions\AccountNotFoundException;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly final class UpdateAccountCommandHandler
{
    public function __construct(
        private AccountRepositoryInterface $repository,
    ){}

    /**
     * @throws EmptyIdNotAllowedException
     * @throws AccountNotFoundException
     */
    public function __invoke(UpdateAccountCommand $command): void
    {
        $account = $this->repository->findOne(new AggregateRootId($command->id));

        if ($account)
        {
            $account->rename($command->name);
            $account->changeDescription($command->description);
            $this->repository->save($account);
        }
        else
        {
            throw new AccountNotFoundException($command->id);
        }
    }
}
