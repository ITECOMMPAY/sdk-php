<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\PaymentConfirmationProcessHook;
use PHPUnit\Framework\TestCase;

class PaymentConfirmationProcessHookTest extends TestCase
{
    private function createHook(): PaymentConfirmationProcessHook
    {
        return new PaymentConfirmationProcessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payment confirmation',
                'status' => 'external processing'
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

        $callback = new GateCallback([
            'operation' => [
                'type' => 'payment confirmation',
                'status' => 'decline'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => null
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
