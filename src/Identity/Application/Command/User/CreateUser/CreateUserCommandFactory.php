<?php
namespace App\Identity\Application\Command\User\CreateUser;

use App\Identity\Domain\Model\UserRole;
use App\Shared\Application\Service\ApplicationDataValidator;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;

class CreateUserCommandFactory
{
    public function __construct(
        public ApplicationDataValidator $validator
    ){}

    /**
     * @throws EmptyIdNotAllowedException
     */
    public function createFromDto(CreateUserDto $dto): CreateUserCommand
    {
        $role = $dto->role !== null
            ? UserRole::systemRoleFrom($dto->role)
            : UserRole::USER;

        $cmd = new CreateUserCommand(
            AggregateRootId::generateId()->toString(),
            $dto->email,
            $dto->password,
            $dto->firstName,
            $dto->lastName,
            $role,
        );
        $this->validator->validate($cmd);

        return $cmd;
    }
}
