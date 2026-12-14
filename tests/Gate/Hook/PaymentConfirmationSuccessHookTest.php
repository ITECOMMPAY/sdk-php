<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\PaymentConfirmationSuccessHook;
use PHPUnit\Framework\TestCase;

class PaymentConfirmationSuccessHookTest extends TestCase
{
    private function createHook(): PaymentConfirmationSuccessHook
    {
        return new PaymentConfirmationSuccessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payment confirmation',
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
                'type' => 'payment confirmation',
                'status' => 'decline'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
