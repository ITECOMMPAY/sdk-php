<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Serialization;

use Ecommpay\PaymentPage\Dto\CustomerParams;
use Ecommpay\PaymentPage\Serialization\CustomerParamsSerializer;
use PHPUnit\Framework\TestCase;

class CustomerParamsSerializerTest extends TestCase
{
    private CustomerParamsSerializer $serializer;

    protected function setUp(): void
    {
        $this->serializer = new CustomerParamsSerializer();
    }

    public function testSerialize(): void
    {
        $accountInfo = [
            'customer' => [
                'address_match' => 'Y',
                'home_phone' => '442055526608',
                'work_phone' => '442055537709',
                'account' => [
                    'additional' => 'gamer12345',
                    'age_indicator' => '01',
                    'date' => '01-10-2022'
                ]
            ]
        ];

        $mpiResult = [
            'customer' => [
                'mpi_result' => [
                    'acs_operation_id' => '00000000-0005-5a5a-8000-016d3ea31d54',
                    'authentication_flow' => '01',
                    'authentication_timestamp' => '202210111050',
                ]
            ]
        ];

        $shipping = [
            'customer' => [
                'shipping' => [
                    'type' => '01',
                    'delivery_time' => '01',
                    'delivery_email' => 'test@gmail.com',
                    'address_usage_indicator' => '01',
                    'address_usage' => '01-10-2022',
                    'city' => 'London',
                    'country' => 'GB'
                ]
            ]
        ];

        $customer = new CustomerParams(
            'test-customer',
            'John',
            'Doe',
            '1234567890',
            'john.doe@example.com',
            'US',
            'FL',
            'Miami',
            '01-01-2000',
            12345,
            '824 NW 2nd AveMiami, FL 33136',
            'test-account-number',
            'Downtown Miami',
            'level-1',
            'James',
            'test-street',
            '33136',
            $accountInfo,
            $mpiResult,
            $shipping
        );

        $result = $this->serializer->serialize($customer);

        $this->assertSame('test-customer', $result['customer_id']);
        $this->assertSame('John', $result['customer_first_name']);
        $this->assertSame('Doe', $result['customer_last_name']);
        $this->assertSame('1234567890', $result['customer_phone']);
        $this->assertSame('john.doe@example.com', $result['customer_email']);
        $this->assertSame('US', $result['customer_country']);
        $this->assertSame('FL', $result['customer_state']);
        $this->assertSame('Miami', $result['customer_city']);
        $this->assertSame('01-01-2000', $result['customer_day_of_birth']);
        $this->assertSame(12345, $result['customer_ssn']);
        $this->assertSame('824 NW 2nd AveMiami, FL 33136', $result['customer_address']);
        $this->assertSame('test-account-number', $result['customer_account_number']);
        $this->assertSame('Downtown Miami', $result['customer_birthplace']);
        $this->assertSame('level-1', $result['customer_identification_level']);
        $this->assertSame('James', $result['customer_middle_name']);
        $this->assertSame('test-street', $result['customer_street']);
        $this->assertSame('33136', $result['customer_zip']);
        $this->assertSame(
            base64_encode(json_encode($accountInfo)),
            $result['customer_account_info'],
        );
        $this->assertSame(
            base64_encode(json_encode($mpiResult)),
            $result['customer_mpi_result'],
        );
        $this->assertSame(
            base64_encode(json_encode($shipping)),
            $result['customer_shipping'],
        );
    }
}
