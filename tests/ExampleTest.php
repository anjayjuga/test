<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ExampleTest extends TestCase
{
    public function testAddition(): void
    {
        $this->assertEquals(4, 2 + 2);
    }

    public function testStringContains(): void
    {
        $this->assertStringContainsString('hello', 'hello world');
    }
}
?>
