<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\AwaitingCaptureHook;
use PHPUnit\Framework\TestCase;

class AwaitingCaptureHookTest extends TestCase
{
    private function createHook(): AwaitingCaptureHook
    {
        return new AwaitingCaptureHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'auth',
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
                'type' => 'auth',
                'status' => 'decline'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
