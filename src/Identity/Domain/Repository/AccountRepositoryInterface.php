<?php
namespace App\Identity\Domain\Repository;

use App\Identity\Domain\Model\Account;
use App\Shared\Domain\ValueObjects\AggregateRootId;

interface AccountRepositoryInterface
{
    public function findOne(AggregateRootId $id): ?Account;
    public function findAll(?int $limit = null, ?int $offset = null): array;
    public function save(Account $account): void;
    public function delete(Account $account): void;
}
