<?php

namespace App\Identity\Application\Command\User\UpdateUser;

use App\Identity\Domain\Model\UserRole;

class UpdateUserCommandFactory
{
    public function createFromRequestDto(UpdateUserRouteDto $userId, UpdateUserDto $dto): UpdateUserCommand
    {
        $role = $dto->role !== null
            ? UserRole::systemRoleFrom($dto->role)
            : null;

        return new UpdateUserCommand(
            $userId->id,
            $dto->email,
            $dto->password,
            $dto->firstName,
            $dto->lastName,
            $role,
        );
    }
}
