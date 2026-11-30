<?php
namespace App\Identity\Application\Query\Account;

use App\Identity\Domain\Model\Account;
use DateTimeImmutable;
use Symfony\Component\Validator\Constraints as Assert;

readonly final class AccountDto
{
    public function __construct(
        #[Assert\Uuid]
        public string $id,

        #[Assert\NotBlank]
        public string $name,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
        public ?string $description = null
    ){}

    public static function fromDomain(Account $account): self
    {
        return new self(
            $account->getId()->toString(),
            $account->getName()->value(),
            $account->getCreatedAt(),
            $account->getUpdatedAt(),
            $account->getDescription()
        );
    }
}
