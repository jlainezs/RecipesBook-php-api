<?php
namespace App\Identity\Application\Command\Account\DeleteAccount;

use App\Identity\Domain\Exceptions\AccountNotFoundException;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DeleteAccountCommandHandler
{
    public function __construct(private AccountRepositoryInterface $repository)
    {}

    /**
     * @throws EmptyIdNotAllowedException
     * @throws AccountNotFoundException
     */
    public function __invoke(DeleteAccountCommand $command): void
    {
        $account = $this->repository->findOne(new AggregateRootId($command->id));

        if ($account)
        {
            $this->repository->delete($account);
        }
        else
        {
            throw new AccountNotFoundException($command->id);
        }
    }
}
