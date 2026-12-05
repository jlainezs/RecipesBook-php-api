<?php
namespace App\Tests\Unit\Security\Preserntation\Http\Controller;

use App\Identity\Application\Command\User\CreateUser\CreateUserCommand;
use App\Identity\Application\Command\User\CreateUser\CreateUserCommandFactory;
use App\Identity\Application\Command\User\CreateUser\CreateUserDto;
use App\Identity\Domain\Model\UserRole;
use App\Identity\Presentation\Http\Controller\User\CreateUserController;
use App\Identity\Presentation\Http\Resource\UserResource;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class CreateUserControllerTest extends TestCase
{
    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_dispatches_command_and_returns_201(): void
    {
        $commandBus = $this->createMock(CommandBus::class);
        $commandFactory = $this->createMock(CreateUserCommandFactory::class);
        $resource = new UserResource($this->createStub(UrlGeneratorInterface::class));

        $id = AggregateRootId::generateId()->toString();
        $request = new CreateUserDto(
            'eml@eml.com',
            'password',
            'John',
            'Doe',
            UserRole::USER->value
        );

        $commandFactory->expects($this->once())
            ->method('createFromDto')
            ->with($request)
            ->willReturn(new CreateUserCommand(
                $id,
                $request->email,
                $request->password,
                $request->firstName,
                $request->lastName,
                UserRole::USER
            ));

        $commandBus->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(
                fn(CreateUserCommand $cmd) => $cmd->email === $request->email
            ));

        $controller = new CreateUserController($commandBus, $commandFactory, $resource);
        $response = $controller($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }
}
