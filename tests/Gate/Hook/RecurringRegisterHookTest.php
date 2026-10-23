<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\RecurringRegisterHook;
use PHPUnit\Framework\TestCase;

class RecurringRegisterHookTest extends TestCase
{
    private function createHook(): RecurringRegisterHook
    {
        return new RecurringRegisterHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'sale',
                'status' => 'success'
            ],
            'recurring' => [
                'id' => 1
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => [
                'type' => 'auth',
                'status' => 'success'
            ],
            'recurring' => [
                'id' => 1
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
                'status' => 'decline'
            ],
            'recurring' => [
                'id' => 1
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => [
                'type' => 'auth',
                'status' => 'decline'
            ],
            'recurring' => [
                'id' => 1
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));

        $callback = new GateCallback([
            'operation' => [
                'type' => 'sale',
                'status' => 'success'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
