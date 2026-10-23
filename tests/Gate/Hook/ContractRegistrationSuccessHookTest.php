<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\ContractRegistrationSuccessHook;
use PHPUnit\Framework\TestCase;

class ContractRegistrationSuccessHookTest extends TestCase
{
    private function createHook(): ContractRegistrationSuccessHook
    {
        return new ContractRegistrationSuccessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'contract registration',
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
                'type' => 'contract registration',
                'status' => 'decline'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
