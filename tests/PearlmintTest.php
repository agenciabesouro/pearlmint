<?php
/**
 * Tests for pearlmint
 */

use PHPUnit\Framework\TestCase;
use Pearlmint\Pearlmint;

class PearlmintTest extends TestCase {
    private Pearlmint $instance;

    protected function setUp(): void {
        $this->instance = new Pearlmint(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Pearlmint::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
