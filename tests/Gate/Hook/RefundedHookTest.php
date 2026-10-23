<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\RefundedHook;
use PHPUnit\Framework\TestCase;

class RefundedHookTest extends TestCase
{
    private function createHook(): RefundedHook
    {
        return new RefundedHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'reversal',
                'status' => 'success'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => [
                'type' => 'refund reversal',
                'status' => 'success'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'reversal',
                'status' => 'decline'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => [
                'type' => 'refund reversal',
                'status' => 'decline'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
