<?php

declare(strict_types=1);

namespace Tests\Gate\Hook;

use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\Hook\OperationProcessHook;
use PHPUnit\Framework\TestCase;

class OperationProcessHookTest extends TestCase
{
    private function createHook(): OperationProcessHook
    {
        return new OperationProcessHook(fn () => null);
    }

    /**
     * @dataProvider processingStatusProvider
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

    public function processingStatusProvider(): array
    {
        return [
            ['processing'],
            ['awaiting approval'],
            ['awaiting 3ds result'],
            ['awaiting redirect result'],
            ['awaiting customer action'],
            ['awaiting clarification'],
            ['external processing'],
            ['awaiting merchant auth'],
            ['invoice sent'],
            ['invoice cancelled'],
            ['awaiting payment'],
            ['awaiting payout completion'],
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

        $callback = new GateCallback([
            'operation' => [
                'status' => null
            ]
        ]);

        $this->assertFalse($hook->isApplicable($callback));
    }
}
