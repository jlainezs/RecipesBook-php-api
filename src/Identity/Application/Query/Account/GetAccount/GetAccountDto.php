<?php
namespace App\Identity\Application\Query\Account\GetAccount;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class GetAccountDto
{
    public function __construct(
        #[Assert\Uuid]
        public string $id
    ){}
}
