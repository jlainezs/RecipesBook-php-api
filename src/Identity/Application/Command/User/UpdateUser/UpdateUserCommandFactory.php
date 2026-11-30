<?php

namespace App\Identity\Application\Command\User\UpdateUser;

use App\Identity\Domain\Model\UserRole;
use InvalidArgumentException;

class UpdateUserCommandFactory
{
    public function createFromRequestDto(UpdateUserRouteDto $userId, UpdateUserDto $dto): UpdateUserCommand
    {
        return  new UpdateUserCommand(
            $userId->id,
            $dto->email,
            $dto->password,
            $dto->firstName,
            $dto->lastName,
            array_map(
                fn(string $role): UserRole => UserRole::tryFrom($role) ?? throw new InvalidArgumentException("Invalid role specified: {$role}"),
                $dto->roles
            ),
        );
    }
}
