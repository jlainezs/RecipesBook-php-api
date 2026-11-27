<?php
namespace App\Identity\Application\Command\Account\CreateAccount;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class CreateAccountDto
{
    public function __construct(
        #[Assert\NotBlank]
        public string $name,
        public ?string $description = null
    ){}
}
