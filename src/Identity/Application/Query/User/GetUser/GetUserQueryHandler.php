<?php
namespace App\Identity\Application\Query\User\GetUser;

use App\Identity\Application\Query\User\UserDto;
use App\Identity\Domain\Exceptions\UserNotFoundException;
use App\Identity\Domain\Repository\UserRepositoryInterface;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetUserQueryHandler
{
    public function __construct(private UserRepositoryInterface $repository)
    {}

    public function __invoke(GetUserQuery $query): GetUserQueryResponse
    {
        if ($user = $this->repository->findOne(new AggregateRootId($query->id)))
        {
            return new GetUserQueryResponse(UserDto::fromDomain($user) );
        }

        throw new UserNotFoundException($query->id);
    }
}
