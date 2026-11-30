<?php
namespace App\Identity\Application\Command\User\CreateUser;

use App\Identity\Application\Service\ApplicationPasswordHasher;
use App\Identity\Domain\Exceptions\UserEmailAlreadyInUseException;
use App\Identity\Domain\Model\User;
use App\Identity\Domain\Model\UserRole;
use App\Identity\Domain\Repository\UserRepositoryInterface;
use App\Identity\Domain\Service\UserEmailUniquenessChecker;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\Email;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateUserCommandHandler
{
    public function __construct(
        private UserRepositoryInterface   $repository,
        private ApplicationPasswordHasher $applicationPasswordHasher,
        private UserEmailUniquenessChecker $emailUniquenessChecker,
    ){}

    /**
     * @throws EmptyIdNotAllowedException
     * @throws UserEmailAlreadyInUseException
     */
    public function __invoke(CreateUserCommand $command): void
    {
        $this->emailUniquenessChecker->isEmailUnique(new Email($command->email));
        $roles = empty($command->roles)
            ? [UserRole::USER]
            : $command->roles;

        $user = User::create(
            id: $command->id,
            email: $command->email,
            password: '',
            firstName: $command->firstName,
            lastName: $command->lastName,
            roles: [],
        );
        $user->setRoles($roles);

        $hashedPassword = $this->applicationPasswordHasher->hash($user, $command->password);
        $user->changePassword($hashedPassword);
        $this->repository->save($user);
    }
}
