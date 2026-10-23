<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\AccountVerificationSuccessHook;
use PHPUnit\Framework\TestCase;

class AccountVerificationSuccessHookTest extends TestCase
{
    private function createHook(): AccountVerificationSuccessHook
    {
        return new AccountVerificationSuccessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'account verification',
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
                'type' => 'account verification',
                'status' => 'decline'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
