<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\ThreeDsChallengeFlowHook;
use PHPUnit\Framework\TestCase;

class ThreeDsChallengeFlowHookTest extends TestCase
{
    private function createHook(): ThreeDsChallengeFlowHook
    {
        return new ThreeDsChallengeFlowHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'threeds2' => [
                'redirect' => 'something'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));

        $callback = new GateCallback([
            'acs' => 'something'
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'status' => 'decline',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
