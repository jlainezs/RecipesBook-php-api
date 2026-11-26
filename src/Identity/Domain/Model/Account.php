<?php
namespace App\Identity\Domain\Model;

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
        private readonly DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt
    ){}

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
}
