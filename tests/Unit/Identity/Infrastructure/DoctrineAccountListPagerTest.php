<?php
namespace App\Tests\Unit\Identity\Infrastructure;

use App\Identity\Domain\Repository\AccountRepositoryInterface;
use App\Identity\Infrastructure\DoctrineAccountsListPager;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DoctrineAccountListPagerTest extends TestCase
{
    private DoctrineAccountsListPager $pager;
    private AccountRepositoryInterface $repository;

    public function setUp(): void
    {
        parent::setUp();
        $this->repository = $this->createMock(AccountRepositoryInterface::class);
        $this->pager = new DoctrineAccountsListPager($this->repository);
    }

    #[Test]
    public function it_should_return_an_empty_list_when_there_are_no_accounts()
    {
        $this->repository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $result = $this->pager->items(1, 10);
        $this->assertCount(0, $result);
    }
}
