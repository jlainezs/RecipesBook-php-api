<?php
namespace App\Tests\Unit\Security\Application\Command\User\UpdateUser;
use App\Identity\Application\Command\User\UpdateUser\UpdateUserCommand;
use App\Identity\Application\Command\User\UpdateUser\UpdateUserCommandHandler;
use App\Identity\Application\Service\ApplicationPasswordHasher;
use App\Identity\Domain\Exceptions\UserEmailAlreadyInUseException;
use App\Identity\Domain\Exceptions\UserNotFoundException;
use App\Identity\Domain\Model\User;
use App\Identity\Domain\Model\UserRole;
use App\Identity\Domain\Repository\UserRepositoryInterface;
use App\Identity\Domain\Service\UserEmailUniquenessChecker;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AllowMockObjectsWithoutExpectations]
class UpdateUserCommandHandlerTest extends TestCase
{
    private UserRepositoryInterface $repository;
    private UpdateUserCommandHandler $handler;
    private ApplicationPasswordHasher $passwordHasher;
    private UserPasswordHasherInterface $userPasswordHasherInterface;
    private UserEmailUniquenessChecker $emailUniquenessChecker;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(UserRepositoryInterface::class);
        $this->userPasswordHasherInterface = $this->createMock(UserPasswordHasherInterface::class);
        $this->passwordHasher = new ApplicationPasswordHasher($this->userPasswordHasherInterface);
        $this->emailUniquenessChecker = $this->createMock(UserEmailUniquenessChecker::class);
        $this->handler = new UpdateUserCommandHandler($this->repository, $this->passwordHasher, $this->emailUniquenessChecker);
    }

    /**
     * @throws EmptyIdNotAllowedException
     * @throws UserNotFoundException
     * @throws UserEmailAlreadyInUseException
     */
    #[Test]
    public function it_creates_an_user(): void
    {
        $this->emailUniquenessChecker
            ->expects($this->once())
            ->method('isEmailUniqueExceptUser')
            ->withAnyParameters();
        $user = User::create(
            AggregateRootId::generateId()->toString(),
            'eml@eml.com',
            'password',
            'first',
            'last',
            UserRole::USER
        );
        $id = $user->getId();

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($user);

        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($this->callback(
                fn(AggregateRootId $userId) => $userId->toString() === $id->toString()
            ))->willReturn($user);

        ($this->handler)(new UpdateUserCommand(
            $id->toString(),
            'eml@eml1.com',
            'password2',
            'firstUpdated',
            'lastUpdated',
            UserRole::ADMIN
        ));
        $this->assertEquals('eml@eml1.com', $user->getEmail());
        $this->assertEquals('firstUpdated', $user->getFirstName()->value());
        $this->assertEquals('lastUpdated', $user->getLastName()->value());
        $this->assertEquals(UserRole::ADMIN, $user->getRole());
    }

    /**
     * @throws EmptyIdNotAllowedException
     * @throws UserNotFoundException
     * @throws UserEmailAlreadyInUseException
     */
    #[Test]
    public function it_does_not_change_password_if_it_is_not_provided(): void
    {
        $user = User::create(
            AggregateRootId::generateId()->toString(),
            'eml@eml.com',
            'password',
            'first',
            'last',
            UserRole::USER
        );
        $id = $user->getId();

        $this->repository
            ->expects($this->once())
            ->method('save')
            ->with($user);
        $this->emailUniquenessChecker
            ->expects($this->once())
            ->method('isEmailUniqueExceptUser')
            ->withAnyParameters();
        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($this->callback(
                fn(AggregateRootId $userId) => $userId->toString() === $id->toString()
            ))->willReturn($user);

        ($this->handler)(new UpdateUserCommand(
            $id->toString(),
            'eml@eml1.com',
            null,
            'firstUpdated',
            'lastUpdated',
            null
        ));
        $this->assertEquals('eml@eml1.com', $user->getEmail());
        $this->assertEquals('firstUpdated', $user->getFirstName()->value());
        $this->assertEquals('lastUpdated', $user->getLastName()->value());
        $this->assertEquals(UserRole::USER, $user->getRole());
    }

    /**
     * @throws EmptyIdNotAllowedException
     * @throws UserEmailAlreadyInUseException
     */
    #[Test]
    public function it_throws_when_user_is_not_found(): void
    {
        $id = '3fa85f64-5717-4562-b3fc-2c963f66afa6';
        $this->repository
            ->expects($this->once())
            ->method('findOne')
            ->with($id)
            ->willReturn(null);
        $this->emailUniquenessChecker
            ->expects($this->once())
            ->method('isEmailUniqueExceptUser')
            ->withAnyParameters();
        $this->repository
            ->expects($this->never())
            ->method('save');

        $this->expectException(UserNotFoundException::class);
        ($this->handler)(new UpdateUserCommand(
            $id,
            'eml@eml.com',
            'password',
            'first',
            'last',
            null
        ));
    }
}
