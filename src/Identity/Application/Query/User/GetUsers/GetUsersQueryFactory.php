<?php
namespace App\Identity\Application\Query\User\GetUsers;

class GetUsersQueryFactory
{
    public function createFromDto(GetUsersDto $dto): GetUsersQuery
    {
        return new GetUsersQuery(
            $dto->page->offset,
            $dto->page->limit
        );
    }
}
