<?php

namespace App\Tests\Unit\Identity\Application\Command\Account;

use App\Identity\Application\Command\Account\DeleteAccount\DeleteAccountCommand;
use App\Identity\Application\Command\Account\DeleteAccount\DeleteAccountCommandHandler;
use App\Identity\Domain\Exceptions\AccountNotFoundException;
use App\Identity\Domain\Model\Account;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DeleteAccountCommandHandlerTest extends TestCase
{
    private AccountRepositoryInterface $repository;
    private DeleteAccountCommandHandler $handler;

    public function setUp(): void
    {
        $this->repository = $this->createMock(AccountRepositoryInterface::class);
        $this->handler = new DeleteAccountCommandHandler($this->repository);
    }

    /**
     * @throws EmptyIdNotAllowedException
     * @throws AccountNotFoundException
     */
    #[Test]
    public function it_deletes_the_account(): void
    {
        $id = AggregateRootId::generateId();
        $idStr = $id->toString();

        $account = Account::create($id, 'test', 'test description');
        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($id)
            ->willReturn($account);
        $this->repository
            ->expects($this->once())
            ->method('delete')
            ->with($account);
        ($this->handler)(new DeleteAccountCommand($idStr));
    }
}
