<?php
namespace App\Identity\Presentation\Http\Controller\Account;

use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQueryDto;
use App\Identity\Application\Query\Account\GetAccounts\GetAccountsQueryFactory;
use App\Identity\Presentation\Http\Resource\AccountResource;
use App\Shared\Application\Bus\QueryBus;
use App\Shared\Presentation\Http\JsonApi\JsonApi;
use App\Shared\Presentation\Http\JsonApi\JsonApiResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;

final class GetAccountsController extends AbstractController
{
    public function __construct(
        private readonly QueryBus $queryBus,
        private readonly GetAccountsQueryFactory $queryFactory,
        private readonly AccountResource $resource,
    ){}

    #[Route('/accounts', name: 'account_list', defaults: [JsonApi::ROUTE_FLAG => true], methods: ['GET'])]
    public function __invoke(
        #[MapQueryString(validationFailedStatusCode: Response::HTTP_BAD_REQUEST)]
        GetAccountsQueryDto $queryDto
    ): JsonApiResponse
    {
        $query = $this->queryFactory->createFromDto($queryDto);
        $response = $this->queryBus->ask($query);

        return new JsonApiResponse(
            $this->resource->collection($response->items, $query->offset, $query->limit)
        );
    }
}
