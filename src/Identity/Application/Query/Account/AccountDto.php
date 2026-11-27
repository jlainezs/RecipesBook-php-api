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
        public ?string $description = null,
        public  DateTimeImmutable $createdAt,
        public  DateTimeImmutable $updatedAt

    ){}

    public static function fromDomain(Account $account): self
    {
        return new self(
            $account->getId()->toString(),
            $account->getName()->value(),
            $account->getDescription(),
            $account->getCreatedAt(),
            $account->getUpdatedAt()
        );
    }
}
