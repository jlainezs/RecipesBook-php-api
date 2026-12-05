<?php
namespace App\Identity\Domain\Model;

use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use DateTimeImmutable;

final class AccountMember
{
    private function __construct(
        private readonly AggregateRootId $id,
        private Account $account,
        private User $user,
        private UserRole $role,
        private readonly DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt,
    ){}

    /**
     * @throws EmptyIdNotAllowedException
     */
    public static function create(
        Account $account,
        User $user,
        UserRole $role = UserRole::USER,
    ): self
    {
        return new self(
            id: AggregateRootId::generateId(),
            account: $account,
            user: $user,
            role: $role,
            createdAt: new DateTimeImmutable(),
            updatedAt: new DateTimeImmutable(),
        );
    }

    public function getId(): AggregateRootId
    {
        return $this->id;
    }

    public function getAccount(): Account
    {
        return $this->account;
    }

    public function getAccountId(): AggregateRootId
    {
        return $this->account->getId();
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getUserId(): AggregateRootId
    {
        return $this->user->getId();
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function isOwner(): bool
    {
        return $this->role === UserRole::OWNER;
    }

    public function changeRole(UserRole $role): void
    {
        $this->role = $role;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}
