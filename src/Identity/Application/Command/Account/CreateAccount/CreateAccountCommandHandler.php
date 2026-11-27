<?php
namespace App\Identity\Application\Command\Account\CreateAccount;

use App\Identity\Domain\Model\Account;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateAccountCommandHandler
{
    public function __construct(
        private AccountRepositoryInterface $repository,
    ){}

    public function __invoke(CreateAccountCommand $command):void
    {
        $account = Account::create(
            $command->id,
            $command->name,
            $command->description
        );

        $this->repository->save($account);
    }
}
