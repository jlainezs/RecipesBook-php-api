<?php
namespace App\Identity\Presentation\Http\Controller\Account;

use App\Identity\Application\Query\Account\GetAccount\GetAccountDto;
use App\Identity\Application\Query\Account\GetAccount\GetAccountQueryFactory;
use App\Identity\Presentation\Http\Resource\AccountResource;
use App\Shared\Application\Bus\QueryBus;
use App\Shared\Presentation\Http\JsonApi\JsonApi;
use App\Shared\Presentation\Http\JsonApi\JsonApiResponse;
use App\Shared\Presentation\Http\ValueResolver\MapRouteParameter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

final class GetAccountController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus,
        private readonly GetAccountQueryFactory $queryFactory,
        private readonly AccountResource $resource
    ){}

    #[Route('/api/v1/accounts/{id}', name: 'account_get_instance', defaults: [JsonApi::ROUTE_FLAG => true], methods: ['GET'])]
    public function __invoke(#[MapRouteParameter] GetAccountDto $dto): JsonApiResponse
    {
        $query = $this->queryFactory->createFromDto($dto);
        $response = $this->queryBus->ask($query);

        return new JsonApiResponse($this->resource->item($response->accountDto));
    }
}
