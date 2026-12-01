<?php
namespace App\Identity\Presentation\Http\Controller\Account;

use App\Identity\Application\Command\Account\CreateAccount\CreateAccountCommandFactory;
use App\Identity\Application\Command\Account\CreateAccount\CreateAccountDto;
use App\Identity\Presentation\Http\Resource\AccountResource;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Presentation\Http\JsonApi\JsonApi;
use App\Shared\Presentation\Http\JsonApi\JsonApiResponse;
use App\Shared\Presentation\Http\ValueResolver\MapJsonApiPayload;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CreateAccountController extends AbstractController
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly CreateAccountCommandFactory $commandFactory,
        private readonly AccountResource $resource,
    ){}

    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Route('/api/v1/accounts', 'account_create', defaults: [JsonApi::ROUTE_FLAG => true], methods: ['POST'])]
    public function __invoke(
        #[MapJsonApiPayload(AccountResource::TYPE)]
        CreateAccountDto $request
    ):JsonApiResponse
    {
        $cmd = $this->commandFactory->createFromDto($request);
        $this->commandBus->dispatch($cmd);

        return new JsonApiResponse(
            document: $this->resource->itemReference($cmd->id),
            status: Response::HTTP_CREATED,
            headers: [
                'Location' => $this->resource->selfUrl($cmd->id),
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
            ]
        );
    }
}
