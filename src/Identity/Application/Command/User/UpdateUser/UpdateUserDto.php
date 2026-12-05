<?php
namespace App\Identity\Application\Command\User\UpdateUser;

final readonly class UpdateUserDto
{
    public function __construct(
        public string $email,
        public ?string $password,
        public string $firstName,
        public string $lastName,
        public ?string $role = null,
    ){}
}
