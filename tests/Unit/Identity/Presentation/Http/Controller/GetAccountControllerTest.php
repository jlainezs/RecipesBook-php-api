<?php
namespace App\Tests\Unit\Identity\Presentation\Http\Controller;

use App\Identity\Application\Query\Account\AccountDto;
use App\Identity\Application\Query\Account\GetAccount\GetAccountDto;
use App\Identity\Application\Query\Account\GetAccount\GetAccountQuery;
use App\Identity\Application\Query\Account\GetAccount\GetAccountQueryFactory;
use App\Identity\Application\Query\Account\GetAccount\GetAccountResponse;
use App\Identity\Presentation\Http\Controller\Account\GetAccountController;
use App\Identity\Presentation\Http\Resource\AccountResource;
use App\Shared\Application\Bus\QueryBus;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class GetAccountControllerTest extends TestCase
{
    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_should_return_account_resource(): void
    {
        $id = AggregateRootId::generateId()->toString();
        $dto = new AccountDto(
            $id,
            'test',
            new DateTimeImmutable(),
            new DateTimeImmutable(),
            'text description',
        );
        $queryBus = $this->createMock(QueryBus::class);
        $queryFactory = $this->createMock(GetAccountQueryFactory::class);
        $resource = new AccountResource($this->createStub(UrlGeneratorInterface::class));
        $request = new GetAccountDto($id);

        $queryFactory->expects($this->once())
            ->method('createFromDto')
            ->withAnyParameters()
            ->willReturn(new GetAccountQuery(
                $request->id
            ));
        $queryBus->expects($this->once())
            ->method('ask')
            ->withAnyParameters()
            ->willReturn(
                new GetAccountResponse($dto)
            );

        $controller = new GetAccountController($queryBus, $queryFactory, $resource);
        $response = $controller($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }
}
