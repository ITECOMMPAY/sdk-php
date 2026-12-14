<?php

declare(strict_types=1);

namespace Tests\Gate;

use Ecommpay\Gate\GateResponse;
use PHPUnit\Framework\TestCase;

class GateResponseTest extends TestCase
{
    public function testGateResponse(): void
    {
        $data = [
            'status' => 'success',
            'request_id' => '12345',
            'payment_id' => 'test-payment',
            'payment_date' => '01-01-2027',
            'customer' => [
                'first_name' => 'John',
                'last_name' => 'Doe',
            ]
        ];

        $gateResponse = new GateResponse($data);

        $this->assertSame('success', $gateResponse->getStatus());
        $this->assertSame('12345', $gateResponse->getRequestId());
        $this->assertSame('test-payment', $gateResponse->getPaymentId());
        $this->assertSame('01-01-2027', $gateResponse->getValue('payment_date'));
        $this->assertIsArray($gateResponse->getValue('customer'));
        $this->assertSame('John', $gateResponse->getValue('customer.first_name'));
        $this->assertSame('Doe', $gateResponse->getValue('customer.last_name'));
        $this->assertSame($data, $gateResponse->getRawData());
    }
}
