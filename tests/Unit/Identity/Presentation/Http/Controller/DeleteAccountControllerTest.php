<?php
namespace App\Tests\Unit\Identity\Presentation\Http\Controller;

use App\Identity\Application\Command\Account\DeleteAccount\DeleteAccountCommand;
use App\Identity\Application\Command\Account\DeleteAccount\DeleteAccountCommandFactory;
use App\Identity\Application\Command\Account\DeleteAccount\DeleteAccountRouteDto;
use App\Identity\Presentation\Http\Controller\Account\DeleteAccountController;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

class DeleteAccountControllerTest extends TestCase
{
    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_validates_the_request_and_returns_204(): void
    {
        $commandBus = $this->createMock(CommandBus::class);
        $cmdFactory = $this->createMock(DeleteAccountCommandFactory::class);
        $id = AggregateRootId::generateId()->toString();
        $request = new DeleteAccountRouteDto($id);

        $commandBus->expects($this->once())
            ->method('dispatch')
            ->withAnyParameters();
        $cmdFactory->expects($this->once())
            ->method('createFromDto')
            ->withAnyParameters()
            ->willReturn(new DeleteAccountCommand($request->id));
        $controller = new DeleteAccountController($commandBus, $cmdFactory);

        $response = $controller($request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());

    }
}
