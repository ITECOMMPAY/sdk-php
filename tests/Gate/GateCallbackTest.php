<?php

declare(strict_types=1);

namespace Tests\Gate;

use Ecommpay\Gate\GateCallback;
use PHPUnit\Framework\TestCase;

class GateCallbackTest extends TestCase
{
    public function testGateCallback(): void
    {
        $data = [
            'project_id' => 1,
            'decision' => [
                'message' => 'T',
            ],
            'account' => [
                'number' => '424242******4242',
                'type' => 'visa',
                'card_holder' => 'JOHN DOE',
                'expiry_month' => '01',
                'expiry_year' => '2029',
            ],
            'payment' => [
                'id' => 'test',
                'type' => 'purchase',
                'status' => 'success',
                'date' => '2026-10-13T13:24:27+0000',
                'method' => 'card',
                'sum' => [
                    'amount' => 1000,
                    'currency' => 'USD',
                ]
            ],
            'operation' => [
                'id' => 598,
                'type' => 'sale',
                'status' => 'success',
                'sum_initial' => [
                    'amount' => 1000,
                    'currency' => 'USD',
                ],
                'sum_converted' => [
                    'amount' => 8900,
                    'currency' => 'EUR',
                ],
                'message' => 'test-operation-message',
            ],
            'customer' => [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone' => '1234567890'
            ],
            'recurring' => [
                'id' => 45356
            ]
        ];

        $callback = new GateCallback($data);

        $this->assertSame($data, $callback->getRawData());
        $this->assertIsArray($callback->getPaymentData());
        $this->assertSame($data['payment'], $callback->getPaymentData());
        $this->assertSame('success', $callback->getPaymentStatus());
        $this->assertSame('test', $callback->getPaymentId());
        $this->assertSame('card', $callback->getPaymentMethod());
        $this->assertSame(598, $callback->getOperationId());
        $this->assertSame('success', $callback->getOperationStatus());
        $this->assertSame('sale', $callback->getOperationType());
        $this->assertSame(45356, $callback->getRecurringId());
        $this->assertSame(1000, $callback->getPaymentAmount());
        $this->assertSame('USD', $callback->getPaymentCurrency());
        $this->assertSame(1000, $callback->getInitialAmount());
        $this->assertSame('USD', $callback->getInitialCurrency());
        $this->assertSame(8900, $callback->getConvertedAmount());
        $this->assertSame('EUR', $callback->getConvertedCurrency());
        $this->assertSame('test-operation-message', $callback->getOperationMessage());
        $this->assertIsArray($callback->getCustomerData());
        $this->assertSame($data['customer'], $callback->getCustomerData());
        $this->assertIsArray($callback->getValue('account'));
        $this->assertSame('visa', $callback->getValue('account.type'));
    }
}
