<?php
namespace App\Tests\Unit\Identity\Presentation\Http\Controller;


use App\Identity\Application\Command\Account\CreateAccount\CreateAccountCommand;
use App\Identity\Application\Command\Account\CreateAccount\CreateAccountCommandFactory;
use App\Identity\Application\Command\Account\CreateAccount\CreateAccountDto;
use App\Identity\Presentation\Http\Controller\Account\CreateAccountController;
use App\Identity\Presentation\Http\Resource\AccountResource;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class CreateAccountControllerTest extends TestCase
{
    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_dispatches_command_and_returns_201(): void
    {
        $commandBus = $this->createMock(CommandBus::class);
        $cmdFactory = $this->createMock(CreateAccountCommandFactory::class);
        $resource = new AccountResource($this->createStub(UrlGeneratorInterface::class));
        $request = new CreateAccountDto('test', 'description');

        $cmdFactory->expects($this->once())
            ->method('createFromDto')
            ->withAnyParameters()
            ->willReturn(
                new CreateAccountCommand(
                    AggregateRootId::generateId()->toString(),$request->name, $request->description
                )
            );
        $commandBus->expects($this->once())
            ->method('dispatch')
            ->withAnyParameters();

        $controller = new CreateAccountController($commandBus, $cmdFactory, $resource);

        $response = $controller($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }
}
