<?php
namespace App\Identity\Infrastructure;

use App\Identity\Application\Service\UserItemsPager;
use App\Identity\Domain\Repository\UserRepositoryInterface;

final readonly class DoctrineUsersListPager implements UserItemsPager
{
    public function __construct(
        private UserRepositoryInterface $repository
    ){}

    public function items(int $offset = 0, int $limit = 20): array
    {
        return $this->repository->findAll($limit, $offset);
    }
}
