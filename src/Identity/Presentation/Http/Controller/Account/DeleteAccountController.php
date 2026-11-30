<?php
namespace App\Identity\Presentation\Http\Controller\Account;

use App\Identity\Application\Command\Account\DeleteAccount\DeleteAccountCommandFactory;
use App\Identity\Application\Command\Account\DeleteAccount\DeleteAccountRouteDto;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Presentation\Http\JsonApi\JsonApi;
use App\Shared\Presentation\Http\ValueResolver\MapRouteParameter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DeleteAccountController extends AbstractController
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly DeleteAccountCommandFactory $cmdFactory
    ){}

    #[Route('/api/v1/accounts/{id}', name: 'account_delete', defaults: [JsonApi::ROUTE_FLAG => true], methods: ['DELETE'])]
    public function __invoke(
        #[MapRouteParameter]
        DeleteAccountRouteDto $dto
    ): Response
    {
        $cmd = $this->cmdFactory->createFromDto($dto);
        $this->commandBus->dispatch($cmd);

        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}
