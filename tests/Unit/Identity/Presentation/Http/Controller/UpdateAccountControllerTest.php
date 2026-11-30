<?php
namespace App\Tests\Unit\Identity\Presentation\Http\Controller;

use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountCommand;
use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountCommandFactory;
use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountDto;
use App\Identity\Application\Command\Account\UpdateAccount\UpdateAccountRouteDto;
use App\Identity\Domain\Model\Account;
use App\Identity\Presentation\Http\Controller\Account\UpdateAccountController;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;

class UpdateAccountControllerTest extends TestCase
{
    private CommandBus $commandBus;
    private UpdateAccountCommandFactory $cmdFactory;

    public function setUp(): void
    {
        $this->commandBus = $this->createMock(CommandBus::class);
        $this->cmdFactory = $this->createMock(UpdateAccountCommandFactory::class);
    }

    /**
     * @throws EmptyIdNotAllowedException
     */
    #[Test]
    public function it_updates_an_account()
    {
        $id = AggregateRootId::generateId()->toString();
        $account = Account::create($id, 'test', 'description test');
        $requestRoute = new UpdateAccountRouteDto($account->getId()->toString());
        $requestBody = new UpdateAccountDto($account->getName()->value(), $account->getDescription());

        $this->commandBus
            ->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(
                function(UpdateAccountCommand $cmd) use ($account)
                {
                    return $cmd->id === $account->getId()->toString();
                }
            ));
        $this->cmdFactory
            ->expects($this->once())
            ->method('createFromRequest')
            ->withAnyParameters()
            ->willReturn(new UpdateAccountCommand($requestRoute->id, $requestBody->name, $requestBody->description));
        $controller = new UpdateAccountController($this->commandBus, $this->cmdFactory);
        $response = $controller($requestRoute, $requestBody);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}
