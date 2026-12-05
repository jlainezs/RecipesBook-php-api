<?php
namespace App\Identity\Domain\Model;

use App\Shared\Application\Security\SecurityRole;
use InvalidArgumentException;

enum UserRole: string
{
    case USER = SecurityRole::USER;
    case ADMIN = SecurityRole::ADMIN;
    case SUPER_ADMIN = SecurityRole::SUPER_ADMIN;

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Parses a system-level role value, rejecting account-only roles such as OWNER.
     */
    public static function systemRoleFrom(string $role): self
    {
        $userRole = self::tryFrom($role);

        if ($userRole === null)
        {
            throw new InvalidArgumentException(sprintf('Invalid role specified: %s', $role));
        }

        return $userRole;
    }
}
