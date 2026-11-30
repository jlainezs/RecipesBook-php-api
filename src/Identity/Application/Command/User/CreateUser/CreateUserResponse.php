<?php
namespace App\Identity\Application\Command\User\CreateUser;

class CreateUserResponse
{
    public function __construct(
        public string $userId
    ){}
}
