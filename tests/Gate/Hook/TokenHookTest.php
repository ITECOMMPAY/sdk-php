<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\TokenHook;
use PHPUnit\Framework\TestCase;

class TokenHookTest extends TestCase
{
    private function createHook(): TokenHook
    {
        return new TokenHook(fn () => null);
    }

    public function testIsApplicableReturnsTrue(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'request' => [
                'action' => 'tokenize'
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'request' => [
                'action' => 'not-tokenize'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
