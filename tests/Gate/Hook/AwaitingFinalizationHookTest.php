<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\AwaitingFinalizationHook;
use PHPUnit\Framework\TestCase;

class AwaitingFinalizationHookTest extends TestCase
{
    private function createHook(): AwaitingFinalizationHook
    {
        return new AwaitingFinalizationHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'payment' => [
                'status' => 'awaiting finalization'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'payment' => [
                'status' => 'success'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
