<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\RecurringUpdateSuccessHook;
use PHPUnit\Framework\TestCase;

class RecurringUpdateSuccessHookTest extends TestCase
{
    private function createHook(): RecurringUpdateSuccessHook
    {
        return new RecurringUpdateSuccessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'recurring_update',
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
                'type' => 'recurring_update',
                'status' => 'decline',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
