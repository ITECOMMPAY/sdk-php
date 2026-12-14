<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\OperationFailHook;
use PHPUnit\Framework\TestCase;

class OperationFailHookTest extends TestCase
{
    private function createHook(): OperationFailHook
    {
        return new OperationFailHook(fn () => null);
    }

    /**
     * @dataProvider failedStatusProvider
     */
    public function testIsApplicableReturnsTrue(string $status): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'status' => $status
            ]
        ]);

        $this->assertTrue($hook->isApplicable($callback));
    }

    public function failedStatusProvider(): array
    {
        return [
            ['decline'],
            ['external error'],
            ['internal error'],
            ['expired'],
        ];
    }

    public function testIsApplicableReturnsFalse(): void
    {
        $hook = $this->createHook();

        $callback = new GateCallback([
            'operation' => [
                'status' => 'success'
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
