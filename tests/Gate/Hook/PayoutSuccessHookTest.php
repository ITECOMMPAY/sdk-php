<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\PayoutSuccessHook;
use PHPUnit\Framework\TestCase;

class PayoutSuccessHookTest extends TestCase
{
    private function createHook(): PayoutSuccessHook
    {
        return new PayoutSuccessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payout',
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
                'type' => 'payout',
                'status' => 'decline',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
