<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\ContractRegistrationDeclineHook;
use PHPUnit\Framework\TestCase;

class ContractRegistrationDeclineHookTest extends TestCase
{
    private function createHook(): ContractRegistrationDeclineHook
    {
        return new ContractRegistrationDeclineHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'contract registration',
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
                'type' => 'contract registration',
                'status' => 'success'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
