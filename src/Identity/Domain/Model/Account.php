<?php
namespace App\Identity\Domain\Model;

use App\Identity\Domain\Exceptions\CantDegradeOwnerException;
use App\Identity\Domain\Exceptions\CantRemoveOwnerException;
use App\Identity\Domain\Exceptions\InvalidMemberRoleException;
use App\Identity\Domain\Exceptions\MemberNotBelongToAccountException;
use App\Identity\Domain\Exceptions\OwnerMemberAlreadyExistsException;
use App\Identity\Domain\Exceptions\UserIsAlreadyAMemberException;
use App\Identity\Domain\Exceptions\UserNotAMemberException;
use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\Model\AggregateRoot;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use App\Shared\Domain\ValueObjects\RequiredName;
use DateTimeImmutable;

final class Account extends AggregateRoot
{
    private function __construct(
        private readonly AggregateRootId $id,
        private RequiredName $name,
        private ?string $description,
        private iterable $members,
        private readonly DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt
    ){}

    /**
     * @throws EmptyIdNotAllowedException
     */
    public static function create(
        string $id,
        string $name,
        ?string $description,
    ): self
    {
        return new self(
            id: new AggregateRootId($id),
            name: new RequiredName($name),
            description: $description,
            members: [],
            createdAt: new DateTimeImmutable(),
            updatedAt: new DateTimeImmutable()
        );
    }

    public function getId(): AggregateRootId
    {
        return $this->id;
    }

    public function getName(): RequiredName
    {
        return $this->name;
    }

    public function rename(string $newName): void
    {
        $this->name = new RequiredName($newName);
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function changeDescription(?string $newDescription): void
    {
        $this->description = $newDescription;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getMembers(): iterable
    {
        return $this->members;
    }

    public function addMember(AccountMember $member): void
    {
        if ($member->getAccountId()->toString() !== $this->id->toString())
        {
            throw new MemberNotBelongToAccountException();
        }

        if ($member->isOwner() && $this->getOwnerMember() !== null)
        {
            throw new OwnerMemberAlreadyExistsException();
        }

        if ($member->getRole() === UserRole::OWNER || $member->getRole() === UserRole::SUPER_ADMIN)
        {
            throw new InvalidMemberRoleException();
        }

        if ($this->findMemberByUserId($member->getUserId()) !== null)
        {
            throw new UserIsAlreadyAMemberException();
        }

        $this->members[] = $member;
    }

    public function removeMember(AggregateRootId $userId): void
    {
        foreach ($this->members as $key => $member)
        {
            if ($member->getUserId()->toString() === $userId->toString())
            {
                if ($member->isOwner())
                {
                    throw new CantRemoveOwnerException();
                }

                unset($this->members[$key]);
                return;
            }
        }
    }

    public function changeMemberRole(AggregateRootId $userId, UserRole $role): void
    {
        if (($role === UserRole::OWNER) || ($role === UserRole::SUPER_ADMIN))
        {
            throw new InvalidMemberRoleException();
        }

        $member = $this->findMemberByUserId($userId);
        if ($member === null)
        {
            throw new UserNotAMemberException();
        }

        if ($member->isOwner())
        {
            throw new CantDegradeOwnerException();
        }

        $member->changeRole($role);
    }

    public function transferOwnership(AggregateRootId $newOwnerId, UserRole $previousOwnerNewRole = UserRole::ADMIN): void
    {
        $targetMember = $this->findMemberByUserId($newOwnerId);
        if ($targetMember === null)
        {
            throw new UserNotAMemberException();
        }

        foreach ($this->members as $member)
        {
            if ($member->isOwner())
            {
                $member->changeRole($previousOwnerNewRole);
            }
        }

        $targetMember->changeRole(UserRole::OWNER);
    }

    public function getOwnerMember(): ?AccountMember
    {
        foreach ($this->members as $member)
        {
            if ($member->isOwner())
            {
                return $member;
            }
        }

        return null;
    }

    public function getUserRole(AggregateRootId $userId): ?UserRole
    {
        return $this->findMemberByUserId($userId)?->getRole();
    }

    private function findMemberByUserId(AggregateRootId $userId): ?AccountMember
    {
        foreach ($this->members as $member) {
            if ($member->getUserId()->toString() === $userId->toString()) {
                return $member;
            }
        }

        return null;
    }
}
