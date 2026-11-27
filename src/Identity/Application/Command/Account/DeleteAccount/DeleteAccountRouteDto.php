<?php
namespace App\Identity\Application\Command\Account\DeleteAccount;

use Symfony\Component\Validator\Constraints as Assert;

readonly class DeleteAccountRouteDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $id
    ){}
}
