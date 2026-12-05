<?php
namespace App\Identity\Domain\Model;

use App\Shared\Domain\Exceptions\EmptyIdNotAllowedException;
use App\Shared\Domain\ValueObjects\AggregateRootId;
use App\Shared\Domain\ValueObjects\Email;
use App\Shared\Domain\ValueObjects\RequiredName;
use DateTimeImmutable;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/** https://symfony.com/doc/current/security.html */
final class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public function __construct(
        readonly private AggregateRootId   $id,
        private Email                      $email,
        private string                     $password,
        private RequiredName               $firstName,
        private RequiredName               $lastName,
        private UserRole                   $role,
        private iterable                   $memberOf,
        readonly private DateTimeImmutable $createdAt,
        private DateTimeImmutable          $updatedAt,
    ){}

    /**
     * @throws EmptyIdNotAllowedException
     */
    public static function create(
        string $id,
        string $email,
        string $password,
        string $firstName,
        string $lastName,
        UserRole $role = UserRole::USER,
    ):self {
        return new self(
            id: new AggregateRootId($id),
            email: new Email($email),
            password: $password,
            firstName: new RequiredName($firstName),
            lastName: new RequiredName($lastName),
            role: $role,
            memberOf:[],
            createdAt: new DateTimeImmutable(),
            updatedAt: new DateTimeImmutable(),
        );
    }

    public function getId(): AggregateRootId
    {
        return $this->id;
    }

    /**
     * @inheritDoc
     */
    public function getRoles(): array
    {
        return array_values(array_unique([
            $this->role->value,
            UserRole::USER->value,
        ]));
    }

    public function getRole(): UserRole
    {
        return $this->role;
    }

    public function changeRole(UserRole $role): void
    {
        $this->role = $role;
    }

    public function getMemberOf(): iterable
    {
        return $this->memberOf;
    }

    /**
     * @inheritDoc
     */
    public function getUserIdentifier(): string
    {
        return $this->getEmail()->value();
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function changePassword(string $value): void
    {
        $this->password = $value;
    }

    public function getFirstName(): RequiredName
    {
        return $this->firstName;
    }

    public function changeFirstName(RequiredName $value): void
    {
        $this->firstName = $value;
    }

    public function getLastName(): RequiredName
    {
        return $this->lastName;
    }

    public function changeLastName(RequiredName $value): void
    {
        $this->lastName = $value;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function changeEmail(Email $value): void
    {
        $this->email = $value;
    }

    public function getFullName(): string
    {
        return $this->firstName->value() . ' ' . $this->lastName->value();
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getRoleForAccount(AggregateRootId $accountId): ?UserRole
    {
        foreach ($this->getMemberOf() as $accountMember)
        {
            if ($accountMember->getAccountId()->toString() === $accountId->toString())
            {
                return $accountMember->getRole();
            }
        }

        return null;
    }

    public function isMemberOf(AggregateRootId $accountId): bool
    {
        return $this->getRoleForAccount($accountId) !== null;
    }
}
