<?php
namespace App\Tests\Unit\Identity\Application\Query\GetAccountsQuery;

use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQuery;
use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQueryHandler;
use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQueryResponse;
use App\Identity\Application\Service\AccountItemsPager;
use App\Identity\Domain\Model\Account;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class GetAccountsQueryHandlerTest extends TestCase
{
    private AccountItemsPager&MockObject $pager;
    private GetAccountsQueryHandler $handler;

    protected function setUp(): void
    {
        $this->pager = $this->createMock(AccountItemsPager::class);
        $this->handler = new GetAccountsQueryHandler($this->pager);
    }

    /**
     * @throws EmptyIdNotAllowedException
     */
    public function it_returns_a_response_with_mapped_accounts(): void
    {
        $id1 = AggregateRootId::generateId();
        $account1 = Account::create($id1->toString(), 'Account 1', 'Description 1');
        $id2 = AggregateRootId::generateId();
        $account2 = Account::create($id2->toString(), 'Account 2', 'Description 2');

        $this->pager
            ->expects($this->once())
            ->method('items')
            ->with(0, 20)
            ->willReturn([$account1, $account2]);

        $response = ($this->handler)(new GetAccountsQuery(0, 20));

        $this->assertInstanceOf(GetAccountsQueryResponse::class, $response);
        $this->assertCount(2, $response->accounts);
        $this->assertEquals($account1->getId()->toString(), $response->accounts[0]->id);
        $this->assertEquals($account1->getName()->value(), $response->accounts[0]->name);
        $this->assertEquals($account1->getDescription(), $response->accounts[0]->description);
        $this->assertEquals($account2->getId()->toString(), $response->accounts[1]->id);
        $this->assertEquals($account2->getName()->value(), $response->accounts[1]->name);
        $this->assertEquals($account2->getDescription(), $response->accounts[1]->description);
    }

    #[Test]
    public function it_returns_an_empty_response_when_no_items_are_found(): void
    {
        $this->pager
            ->expects($this->once())
            ->method('items')
            ->with(0, 20)
            ->willReturn([]);

        $response = ($this->handler)(new GetAccountsQuery(0, 20));

        $this->assertInstanceOf(GetAccountsQueryResponse::class, $response);
        $this->assertEmpty($response->accounts);
    }

    #[Test]
    public function it_forwards_offset_and_limit_to_the_pager(): void
    {
        $this->pager
            ->expects($this->once())
            ->method('items')
            ->with(10, 5)
            ->willReturn([]);
        ($this->handler)(new GetAccountsQuery(10, 5));
    }
}
