<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\RecurringUpdateDeclineHook;
use PHPUnit\Framework\TestCase;

class RecurringUpdateDeclineHookTest extends TestCase
{
    private function createHook(): RecurringUpdateDeclineHook
    {
        return new RecurringUpdateDeclineHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'recurring_update',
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
                'type' => 'recurring_update',
                'status' => 'success',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
