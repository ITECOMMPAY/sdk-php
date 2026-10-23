<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\InvoiceSentHook;
use PHPUnit\Framework\TestCase;

class InvoiceSentHookTest extends TestCase
{
    private function createHook(): InvoiceSentHook
    {
        return new InvoiceSentHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'invoice',
                'status' => 'invoice sent'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'invoice',
                'status' => 'expired'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
