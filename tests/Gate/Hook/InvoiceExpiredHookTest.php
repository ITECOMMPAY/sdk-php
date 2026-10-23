<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\InvoiceExpiredHook;
use PHPUnit\Framework\TestCase;

class InvoiceExpiredHookTest extends TestCase
{
    private function createHook(): InvoiceExpiredHook
    {
        return new InvoiceExpiredHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'invoice',
                'status' => 'expired'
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
                'status' => 'invoice sent'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
