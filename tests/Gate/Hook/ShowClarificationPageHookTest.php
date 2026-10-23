<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\ShowClarificationPageHook;
use PHPUnit\Framework\TestCase;

class ShowClarificationPageHookTest extends TestCase
{
    private function createHook(): ShowClarificationPageHook
    {
        return new ShowClarificationPageHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'status' => 'awaiting clarification'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'status' => 'success',
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
