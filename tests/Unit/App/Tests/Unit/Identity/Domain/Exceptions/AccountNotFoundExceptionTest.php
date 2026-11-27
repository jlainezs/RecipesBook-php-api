<?php
namespace App\Tests\Unit\App\Tests\Unit\Identity\Domain\Exceptions;

use App\Identity\Domain\Exceptions\AccountNotFoundException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class AccountNotFoundExceptionTest extends TestCase
{
    #[Test]
    public function it_includes_the_requested_id_in_the_message(): void
    {
        $id = '3fa85f64-5717-4562-b3fc-2c963f66afa6';
        $exception = new AccountNotFoundException($id);
        $this->assertSame('Account with id "' . $id . '" not found', $exception->getMessage());
    }

}
