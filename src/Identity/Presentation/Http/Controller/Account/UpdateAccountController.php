<?php
namespace App\Identity\Presentation\Http\Controller\Account;

use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountCommandFactory;
use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountDto;
use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountRouteDto;
use App\Identity\Presentation\Http\Resource\AccountResource;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Presentation\Http\JsonApi\JsonApi;
use App\Shared\Presentation\Http\ValueResolver\MapJsonApiPayload;
use App\Shared\Presentation\Http\ValueResolver\MapRouteParameter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UpdateAccountController extends AbstractController
{
    function __construct(
        private readonly CommandBus $commandBus,
        private readonly UpdateAccountCommandFactory $cmdFactory
    ){}

    #[Route('/api/v1/accounts/{id}', name: 'account_update_instance', defaults: [JsonApi::ROUTE_FLAG => true], methods: ['PATCH'])]
    public function __invoke(
        #[MapRouteParameter]
        UpdateAccountRouteDto $routeDto,
        #[MapJsonApiPayload(AccountResource::TYPE)]
        UpdateAccountDto $dto
    ): Response
    {
        $cmd = $this->cmdFactory->createFromRequest($routeDto, $dto);
        $this->commandBus->dispatch($cmd);

        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
