<?php

namespace App\Tests\Unit\Identity\Presentation\Http\Controller;

use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQuery;
use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQueryDto;
use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQueryFactory;
use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQueryResponse;
use App\Identity\Presentation\Http\Controller\Account\GetAccountsController;
use App\Identity\Presentation\Http\Resource\AccountResource;
use App\Shared\Application\Bus\QueryBus;
use App\Shared\Application\Query\PaginatedList\PageDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class GetAccountsControllerTest extends TestCase
{
    private QueryBus $queryBus;
    private GetAccountsQueryFactory $queryFactory;

    protected function setUp(): void
    {
        $this->queryBus = $this->createMock(QueryBus::class);
        $this->queryFactory = $this->createMock(GetAccountsQueryFactory::class);
    }

    #[Test]
    public function it_should_return_accounts(): void
    {
        $request = new GetAccountsQueryDto(new PageDto(0, 10));
        $this->queryBus
            ->expects($this->once())
            ->method('ask')
            ->with($this->callback(
                function (GetAccountsQuery $query) {
                    return $query->offset >= 0
                        && $query->limit > 0;
                }
            ))
            ->willReturn(new GetAccountsQueryResponse([]));
        $this->queryFactory
            ->expects($this->once())
            ->method('createFromDto')
            ->withAnyParameters()
            ->willReturn(new GetAccountsQuery(offset: $request->page->offset, limit: $request->page->limit));

        $controller = new GetAccountsController(
            $this->queryBus,
            $this->queryFactory,
            new AccountResource(
                $this->createStub(UrlGeneratorInterface::class)
            )
        );

        $response = $controller($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $document = json_decode($response->getContent(), true);
        $this->assertSame([], $document['data']);
    }
}
