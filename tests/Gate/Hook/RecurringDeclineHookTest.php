<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\RecurringDeclineHook;
use PHPUnit\Framework\TestCase;

class RecurringDeclineHookTest extends TestCase
{
    private function createHook(): RecurringDeclineHook
    {
        return new RecurringDeclineHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'recurring',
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
                'type' => 'recurring',
                'status' => 'success',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
