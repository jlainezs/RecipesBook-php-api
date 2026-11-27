<?php
namespace App\Tests\Unit\Identity\Application\Command\Account;

use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountCommand;
use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountCommandHandler;
use App\Identity\Domain\Exceptions\AccountNotFoundException;
use App\Identity\Domain\Model\Account;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class UpdateAccountCommandHandlerTest extends TestCase
{
    private AccountRepositoryInterface $repository;
    private UpdateAccountCommandHandler $handler;

    public function setUp(): void
    {
        $this->repository = $this->createMock(AccountRepositoryInterface::class);
        $this->handler = new UpdateAccountCommandHandler($this->repository);
    }

    /**
     * @throws EmptyIdNotAllowedException
     * @throws AccountNotFoundException
     */
    #[Test]
    public function it_renames_and_saves_the_account(): void
    {
        $id = AggregateRootId::generateId();
        $account = Account::create($id->toString(), 'test', 'description');
        $id = $account->getId()->toString();

        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($id)
            ->willReturn($account);
        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($account);

        $command = new UpdateAccountCommand($id, 'new name', 'new description');
        ($this->handler)($command);

        $this->assertEquals('new name', $account->getName()->value());
        $this->assertEquals('new description', $account->getDescription());
    }
}
