<?php
namespace App\Identity\Domain\Model;

use App\Shared\Application\Security\AccountMemberRole;
use InvalidArgumentException;

enum MemberRole: string
{
    case MEMBER = AccountMemberRole::MEMBER;
    case MANAGER = AccountMemberRole::MANAGER;
    case OWNER = AccountMemberRole::OWNER;

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function memberRoleFrom(string $role): self
    {
        $memberRoles = self::tryFrom($role);

        if ($memberRoles === null)
        {
            throw new InvalidArgumentException(
                sprintf('Invalid member role specified: %s', $role)
            );
        }

        return $memberRoles;
    }
}
