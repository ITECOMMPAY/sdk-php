<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\RecurringSuccessHook;
use PHPUnit\Framework\TestCase;

class RecurringSuccessHookTest extends TestCase
{
    private function createHook(): RecurringSuccessHook
    {
        return new RecurringSuccessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'recurring',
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
                'type' => 'recurring',
                'status' => 'decline',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
