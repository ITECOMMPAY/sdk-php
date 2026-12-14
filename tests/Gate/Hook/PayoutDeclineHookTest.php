<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\PayoutDeclineHook;
use PHPUnit\Framework\TestCase;

class PayoutDeclineHookTest extends TestCase
{
    private function createHook(): PayoutDeclineHook
    {
        return new PayoutDeclineHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payout',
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
                'type' => 'payout',
                'status' => 'success',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
