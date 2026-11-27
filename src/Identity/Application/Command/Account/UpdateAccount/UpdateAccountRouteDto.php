<?php
namespace App\Identity\Application\Command\Account\UpdateAccount;

use Symfony\Component\Validator\Constraints as Assert;
class UpdateAccountRouteDto
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Uuid]
        public string $id
    ){}
}
