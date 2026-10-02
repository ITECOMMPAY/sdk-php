<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Serialization;

use Ecommpay\Money;
use Ecommpay\PaymentPage\Dto\BillingParams;
use Ecommpay\PaymentPage\Dto\CustomerParams;
use Ecommpay\PaymentPage\Dto\RecipientParams;
use Ecommpay\PaymentPage\Dto\RedirectParams;
use Ecommpay\PaymentPage\Dto\SenderParams;
use Ecommpay\PaymentPage\Serialization\PaymentParamsSerializer;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\PaymentPage\Dto\RecurringParams;
use PHPUnit\Framework\TestCase;
use DateTimeImmutable;

class PaymentParamsSerializerTest extends TestCase
{
    private PaymentParamsSerializer $serializer;

    protected function setUp(): void
    {
        $this->serializer = new PaymentParamsSerializer();
    }

    public function testSerialize(): void
    {
        $params = new PaymentParams(
            123,
            'test-payment-123',
            Money::fromMajor(10, 'USD')
        );

        $params->accountToken = 'account-token';
        $params->operationType = PaymentParams::OPERATION_TYPE_SALE;
        $params->cssModalWrap = 'css-modal-wrap';
        $params->forcePaymentMethod = 'card';
        $params->languageCode = 'EN';
        $params->merchantFailUrl = 'https://merchant-fail-url';
        $params->merchantSuccessUrl = 'https://merchant-success-url';
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->targetElement = 'target-element';
        $params->paymentExtraParam = 'payment-extra-param';
        $params->paymentDescription = 'test payment';
        $params->regionCode = 'US';
        $params->closeOnMissclick = true;
        $params->forceAcsNewWindow = false;
        $params->bookingInfo = ['room' => '101', 'nights' => 3];
        $params->bestBefore = new DateTimeImmutable('2024-01-01T12:00:00+00:00');

        $params->customer = new CustomerParams(
            'john-doe',
            'John',
            'Doe',
            '1234567890',
            'john.doe@example.com',
            'US',
            'FL',
            'Miami',
            '01-01-2000',
            12345
        );

        $params->billing = new BillingParams(
            '12345',
            'US',
            'FL',
            'Miami',
            '824 NW 2nd AveMiami, FL 33136'
        );

        $params->redirect = new RedirectParams(
            true,
            false,
            RedirectParams::REDIRECT_MODE_IFRAME,
            'https://redirect-fail-url',
            RedirectParams::REDIRECT_MODE_PARENT_PAGE,
            'https://redirect-success-url',
            RedirectParams::REDIRECT_MODE_PARENT_PAGE,
            'https://redirect-tokenize-url'
        );

        $params->recipient = new RecipientParams(
            'Via Dietro Duomo 36',
            'Fran Petrarca',
            'Padova',
            'IT',
            '12-12-1990',
            'Fran',
            'Petrarca',
            '4314220000000056',
            'AK',
            'ON',
            'WID20071304',
            'Fran Petrarca'
        );

        $params->sender = new SenderParams(
            'Via Certaldo 18',
            'Florence',
            'IT',
            'test-descriptor',
            'Gio',
            'Boccaccio',
            '52',
            'WID16061313',
            '50142'
        );

        $params->additionalParams = [
            'custom_field' => 'custom_value',
        ];

        $result = $this->serializer->serialize($params);

        $this->assertSame(123, $result['project_id']);
        $this->assertSame('USD', $result['payment_currency']);
        $this->assertSame(1000, $result['payment_amount']);
        $this->assertSame('test-payment-123', $result['payment_id']);
        $this->assertSame('account-token', $result['account_token']);
        $this->assertSame('sale', $result['operation_type']);
        $this->assertSame('css-modal-wrap', $result['css_modal_wrap']);
        $this->assertSame('card', $result['force_payment_method']);
        $this->assertSame('EN', $result['language_code']);
        $this->assertSame('https://merchant-fail-url', $result['merchant_fail_url']);
        $this->assertSame('https://merchant-success-url', $result['merchant_success_url']);
        $this->assertSame('purchase', $result['mode']);
        $this->assertSame('target-element', $result['target_element']);
        $this->assertSame('payment-extra-param', $result['payment_extra_param']);
        $this->assertSame('test payment', $result['payment_description']);
        $this->assertSame('US', $result['region_code']);
        $this->assertSame(1, $result['close_on_missclick']);
        $this->assertSame(0, $result['force_acs_new_window']);
        $this->assertSame(1, $result['redirect']);
        $this->assertSame(0, $result['redirect_on_mobile']);
        $this->assertSame(
            base64_encode('{"room":"101","nights":3}'),
            $result['booking_info'],
        );
        $this->assertSame('2024-01-01T12:00:00+00:00', $result['best_before']);
        $this->assertArrayNotHasKey('additional_params', $result);
        $this->assertSame('custom_value', $result['custom_field']);
        $this->assertSame('{"id":23}', $result['interface_type']);
        $this->assertArrayHasKey('_sdk_version', $result);
        $this->assertIsString($result['_sdk_version']);

        // Customer
        $this->assertSame('john-doe', $result['customer_id']);
        $this->assertSame('John', $result['customer_first_name']);
        $this->assertSame('Doe', $result['customer_last_name']);
        $this->assertSame('1234567890', $result['customer_phone']);
        $this->assertSame('john.doe@example.com', $result['customer_email']);
        $this->assertSame('US', $result['customer_country']);
        $this->assertSame('FL', $result['customer_state']);
        $this->assertSame('Miami', $result['customer_city']);
        $this->assertSame('01-01-2000', $result['customer_day_of_birth']);
        $this->assertSame(12345, $result['customer_ssn']);

        // Billing
        $this->assertSame('12345', $result['billing_postal']);
        $this->assertSame('US', $result['billing_country']);
        $this->assertSame('FL', $result['billing_region']);
        $this->assertSame('Miami', $result['billing_city']);
        $this->assertSame('824 NW 2nd AveMiami, FL 33136', $result['billing_address']);

        // Redirect
        $this->assertSame('iframe', $result['redirect_fail_mode']);
        $this->assertSame('https://redirect-fail-url', $result['redirect_fail_url']);
        $this->assertSame('parent_page', $result['redirect_success_mode']);
        $this->assertSame('https://redirect-success-url', $result['redirect_success_url']);
        $this->assertSame('parent_page', $result['redirect_tokenize_mode']);
        $this->assertSame('https://redirect-tokenize-url', $result['redirect_tokenize_url']);

        // Recipient
        $this->assertSame('Via Dietro Duomo 36', $result['recipient_address']);
        $this->assertSame('Fran Petrarca', $result['recipient_card_holder']);
        $this->assertSame('Padova', $result['recipient_city']);
        $this->assertSame('IT', $result['recipient_country']);
        $this->assertSame('12-12-1990', $result['recipient_day_of_birth']);
        $this->assertSame('Fran', $result['recipient_first_name']);
        $this->assertSame('Petrarca', $result['recipient_last_name']);
        $this->assertSame('4314220000000056', $result['recipient_pan']);
        $this->assertSame('AK', $result['recipient_state']);
        $this->assertSame('ON', $result['recipient_state_code']);
        $this->assertSame('WID20071304', $result['recipient_wallet_id']);
        $this->assertSame('Fran Petrarca', $result['recipient_wallet_owner']);

        // Sender
        $this->assertSame('Via Certaldo 18', $result['sender_address']);
        $this->assertSame('Florence', $result['sender_city']);
        $this->assertSame('IT', $result['sender_country']);
        $this->assertSame('test-descriptor', $result['sender_descriptor']);
        $this->assertSame('Gio', $result['sender_first_name']);
        $this->assertSame('Boccaccio', $result['sender_last_name']);
        $this->assertSame('52', $result['sender_state']);
        $this->assertSame('WID16061313', $result['sender_wallet_id']);
        $this->assertSame('50142', $result['sender_zip']);
    }

    public function testSerializeOmitsRecurringWhenNull(): void
    {
        $params = new PaymentParams(1);

        $result = $this->serializer->serialize($params);

        $this->assertArrayNotHasKey('recurring', $result);
    }

    public function testSerializeEncodesRecurringDtoAsJsonObjectWhenSet(): void
    {
        $recurring = new RecurringParams();
        $recurring->register = true;
        $recurring->type = RecurringParams::TYPE_REGULAR;
        $recurring->period = RecurringParams::PERIOD_MONTHLY;
        $recurring->amount = 500;
        $recurring->interval = 5;
        $recurring->time = '10:30:30';
        $recurring->startDate = '31-12-2026';
        $recurring->expiryDay = 20;
        $recurring->expiryMonth = 1;
        $recurring->expiryYear = 2027;
        $recurring->scheduledPaymentId = 'scheduled-payment-id';

        $params = new PaymentParams(1);
        $params->recurring = $recurring;

        $result = $this->serializer->serialize($params);

        $this->assertSame(
            '{"register":1,"type":"R","period":"M","amount":500,"interval":5,"time":"10:30:30","start_date":"31-12-2026","expiry_day":20,"expiry_month":1,"expiry_year":2027,"scheduled_payment_id":"scheduled-payment-id"}',
            $result['recurring'],
        );
    }

    public function testSerializeOmitsUnsetOptionalFields(): void
    {
        $params = new PaymentParams(1);

        $result = $this->serializer->serialize($params);

        $this->assertArrayNotHasKey('customer_email', $result);
        $this->assertArrayNotHasKey('billing_country', $result);
    }
}
