<?php
namespace App\Tests\Unit\Identity\Application\Command\Account;

use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountCommand;
use App\Identity\Domain\Model\Account;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class UpdateAccountCommandHandlerTest extends TestCase
{
    private AccountRepositoryInterface $repository;
    private UpdateAccountCommandHandlerTest $handler;

    public function setUp(): void
    {
        $this->repository = $this->createMock(AccountRepositoryInterface::class);
        $this->handler = new UpdateAccountCommandHandlerTest($this->repository);
    }

    #[Test]
    public function it_renames_and_saves_the_account(): void
    {
        $id = AggregateRootId::generateId();
        $account = Account::create($id->toString(), 'test', 'description');

        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($id)
            ->willReturn($account);
        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($account);

        $command = new UpdateAccountCommand($id->toString(), 'new name', 'new description');
        ($this->handler)($command);

        $this->assertEquals('new name', $account->getName()->value());
        $this->assertEquals('new description', $account->getDescription());
    }
}
