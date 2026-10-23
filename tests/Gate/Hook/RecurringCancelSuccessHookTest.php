<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\RecurringCancelSuccessHook;
use PHPUnit\Framework\TestCase;

class RecurringCancelSuccessHookTest extends TestCase
{
    private function createHook(): RecurringCancelSuccessHook
    {
        return new RecurringCancelSuccessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'recurring_cancel',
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
                'type' => 'recurring_cancel',
                'status' => 'decline',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
