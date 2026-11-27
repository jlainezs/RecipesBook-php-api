<?php
namespace App\Identity\Application\Command\Account\UpdateAccount;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class UpdateAccountDto
{
    public function __construct(
        #[Assert\NotBlank]
        public string $name,
        public ?string $description = null
    ){}
}
