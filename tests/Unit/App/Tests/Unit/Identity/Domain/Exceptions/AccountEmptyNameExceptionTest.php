<?php
namespace App\Tests\Unit\Identity\Domain\Exceptions;

use App\Identity\Domain\Exceptions\AccountEmptyNameException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class AccountEmptyNameExceptionTest extends TestCase
{
    #[Test]
    public function it_has_a_descriptive_message(): void
    {
        $exception = new AccountEmptyNameException();
        $this->assertSame('Account name is empty', $exception->getMessage());
    }
}
