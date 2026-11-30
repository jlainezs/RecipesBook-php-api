<?php
namespace App\Tests\Functional\Identity\Infrastructure\Doctrine;

use App\Identity\Domain\Model\Account;
use App\Identity\Domain\Model\User;
use App\Identity\Infrastructure\Repository\UserRepository;
use App\Kernel;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class IdentityMappingTest extends KernelTestCase
{
    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    public function testIdentityEntitiesHaveDoctrineMetadata(): void
    {
        if (!isset($_SERVER['DATABASE_URL']) && !isset($_ENV['DATABASE_URL'])) {
            $_SERVER['DATABASE_URL'] = 'sqlite:///:memory:';
        }

        self::bootKernel();

        $entityManager = self::getContainer()->get('doctrine')->getManager();

        self::assertSame(User::class, $entityManager->getClassMetadata(User::class)->getName());
        self::assertSame(Account::class, $entityManager->getClassMetadata(Account::class)->getName());
        self::assertInstanceOf(UserRepository::class, $entityManager->getRepository(User::class));
    }
}
