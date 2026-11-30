<?php
namespace App\Identity\Application\Service;

use App\Identity\Domain\Model\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final readonly class ApplicationPasswordHasher
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ){}

    public function hash(User $user, string $plainPassword): string
    {
        return $this->passwordHasher->hashPassword($user, $plainPassword);
    }
}
