<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\ThreeDsFrictionlessFlowHook;
use PHPUnit\Framework\TestCase;

class ThreeDsFrictionlessFlowHookTest extends TestCase
{
    private function createHook(): ThreeDsFrictionlessFlowHook
    {
        return new ThreeDsFrictionlessFlowHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'threeds2' => [
                'iframe' => 'something'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'threeds2' => null
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
