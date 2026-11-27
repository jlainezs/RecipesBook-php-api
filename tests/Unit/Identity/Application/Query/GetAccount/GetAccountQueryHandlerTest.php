<?php
namespace App\Tests\Unit\Identity\Application\Query\GetAccount;

use App\Identity\Application\Query\Account\GetAccount\GetAccountQuery;
use App\Identity\Application\Query\Account\GetAccount\GetAccountQueryHandler;
use App\Identity\Application\Query\Account\GetAccount\GetAccountResponse;
use App\Identity\Domain\Exceptions\AccountNotFoundException;
use App\Identity\Domain\Model\Account;
use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class GetAccountQueryHandlerTest extends TestCase
{
    private AccountRepositoryInterface $repository;
    private GetAccountQueryHandler $handler;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(AccountRepositoryInterface::class);
        $this->handler = new GetAccountQueryHandler($this->repository);
    }

    /**
     * @throws EmptyIdNotAllowedException
     * @throws AccountNotFoundException
     */
    #[Test]
    public function it_should_return_account(): void
    {
        $id = AggregateRootId::generateId();
        $account = Account::create($id, 'test', 'description');
        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($id)
            ->willReturn($account);

        $response = ($this->handler)(new GetAccountQuery($id->toString()));

        $this->assertInstanceOf(GetAccountResponse::class, $response);
        $this->assertNotNull($response->accountDto);
        $this->assertSame($id->toString(), $response->accountDto->id);
        $this->assertSame('test', $response->accountDto->name);
    }
}
