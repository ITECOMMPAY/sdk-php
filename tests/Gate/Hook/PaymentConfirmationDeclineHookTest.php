<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\PaymentConfirmationDeclineHook;
use PHPUnit\Framework\TestCase;

class PaymentConfirmationDeclineHookTest extends TestCase
{
    private function createHook(): PaymentConfirmationDeclineHook
    {
        return new PaymentConfirmationDeclineHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payment confirmation',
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
                'type' => 'payment confirmation',
                'status' => 'success'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
