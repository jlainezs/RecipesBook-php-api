<?php
namespace App\Identity\Application\Query\User\GetUser;

use App\Identity\Application\Query\User\UserDto;

final readonly class GetUserQueryResponse
{
    public function __construct(
        public UserDto $user,
    ){}
}
