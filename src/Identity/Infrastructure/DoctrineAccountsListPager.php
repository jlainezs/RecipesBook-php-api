<?php
namespace App\Identity\Infrastructure;

use App\Identity\Application\Service\AccountItemsPager;
use App\Identity\Domain\Repository\AccountRepositoryInterface;

class DoctrineAccountsListPager implements AccountItemsPager
{
    public function __construct(private AccountRepositoryInterface $repository)
    {}

    public function items(int $offset = 0, int $limit = 20): array
    {
        return $this->repository->findAll($limit, $offset);
    }
}
