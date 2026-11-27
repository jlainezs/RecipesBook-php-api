<?php
namespace App\Tests\Unit\Identity\Application\Command\Account;
use App\Identity\Application\Command\Account\CreateAccount\CreateAccountCommand;
use App\Identity\Application\Command\Account\CreateAccount\CreateAccountCommandHandler;
use App\Identity\Domain\Model\Account;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\Exceptions\EmptyRequiredNameException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CreateAccountCommandHandlerTest extends TestCase
{
    private AccountRepositoryInterface $repository;
    private CreateAccountCommandHandler $handler;

    public function setUp(): void
    {
        $this->repository = $this->createMock(AccountRepositoryInterface::class);
        $this->handler = new CreateAccountCommandHandler($this->repository);
    }

    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_should_create_account(): void
    {
        $id = AggregateRootId::generateId()->toString();
        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Account::class));
        ($this->handler)(new CreateAccountCommand($id, 'name','some description'));
    }

    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_should_create_account_with_no_description(): void
    {
        $id = AggregateRootId::generateId()->toString();
        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Account::class));
        ($this->handler)(new CreateAccountCommand($id, 'name'));
    }

    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_throws_and_does_not_save_when_name_is_empty(): void
    {
        $id = AggregateRootId::generateId()->toString();
        $this->repository
            ->expects($this->never())
            ->method('save');
        $this->expectException(EmptyRequiredNameException::class);
        ($this->handler)(new CreateAccountCommand($id, '', 'some description'));
    }

    #[Test]
    public function it_throws_and_does_not_save_when_name_is_whitespace_only(): void
    {
        $id = AggregateRootId::generateId()->toString();
        $this->repository
            ->expects($this->never())
            ->method('save');
        $this->expectException(EmptyRequiredNameException::class);
        ($this->handler)(new CreateAccountCommand($id, '  '));
    }
}
