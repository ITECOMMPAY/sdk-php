<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\PaymentDeclineHook;
use PHPUnit\Framework\TestCase;

class PaymentDeclineHookTest extends TestCase
{
    private function createHook(): PaymentDeclineHook
    {
        return new PaymentDeclineHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'sale',
            ],
            'payment' => [
                'status' => 'decline'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => [
                'type' => 'auth'
            ],
            'payment' => [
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
                'type' => 'sale',
            ],
            'payment' => [
                'status' => 'success'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => [
                'type' => 'auth',
            ],
            'payment' => [
                'status' => 'success'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
