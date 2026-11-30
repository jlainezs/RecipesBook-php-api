<?php
namespace App\Identity\Application\Query\User\GetUsers;

use App\Identity\Application\Query\User\UserDto;
use App\Identity\Application\Service\UserItemsPager;
use App\Identity\Domain\Model\User;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetUsersQueryHandler
{
    public function __construct(private UserItemsPager $list)
    {}

    public function __invoke(GetUsersQuery $query): GetUsersQueryResponse
    {
        $itemsDto = array_map(
            fn(User $user) => UserDto::fromDomain($user),
            $this->list->items($query->offset, $query->limit)
        );

        return new GetUsersQueryResponse($itemsDto);
    }
}
