<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\InvoiceCanceledHook;
use PHPUnit\Framework\TestCase;

class InvoiceCanceledHookTest extends TestCase
{
    private function createHook(): InvoiceCanceledHook
    {
        return new InvoiceCanceledHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'type' => 'invoice',
                'status' => 'invoice cancelled'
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
