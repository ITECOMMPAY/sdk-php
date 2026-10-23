<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\ContractRegistrationProcessHook;
use PHPUnit\Framework\TestCase;

class ContractRegistrationProcessHookTest extends TestCase
{
    private function createHook(): ContractRegistrationProcessHook
    {
        return new ContractRegistrationProcessHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'contract registration',
                'status' => 'processing'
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
