<?php
namespace App\Identity\Application\Query\User\GetUsers;

use App\Identity\Application\Query\User\UserDto;

final readonly class GetUsersQueryResponse
{
    public function __construct(
        /**
         * @var UserDto[]
         */
        public array $items,
    ){}
}
