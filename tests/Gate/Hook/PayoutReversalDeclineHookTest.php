<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\PayoutReversalDeclineHook;
use PHPUnit\Framework\TestCase;

class PayoutReversalDeclineHookTest extends TestCase
{
    private function createHook(): PayoutReversalDeclineHook
    {
        return new PayoutReversalDeclineHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payout reversal',
                'status' => 'decline'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payout reversal',
                'status' => 'success',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
