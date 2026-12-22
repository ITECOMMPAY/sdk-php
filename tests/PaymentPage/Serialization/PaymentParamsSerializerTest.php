<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use Ecommpay\Money;
use Ecommpay\PaymentPage\Dto\AvsParams;
use Ecommpay\PaymentPage\Dto\BillingParams;
use Ecommpay\PaymentPage\Dto\CustomerParams;
use Ecommpay\PaymentPage\Dto\IdentifyDocParams;
use Ecommpay\PaymentPage\Dto\MerchantParams;
use Ecommpay\PaymentPage\Dto\RecipientParams;
use Ecommpay\PaymentPage\Dto\RedirectParams;
use Ecommpay\PaymentPage\Dto\SenderParams;
use Ecommpay\PaymentPage\Serialization\PaymentParamsSerializer;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\PaymentPage\Dto\RecurringParams;
use PHPUnit\Framework\TestCase;
use DateTimeImmutable;
use JsonException;

class PaymentParamsSerializerTest extends TestCase
{
    private PaymentParamsSerializer $serializer;

    protected function setUp(): void
    {
        $this->serializer = new PaymentParamsSerializer();
    }

    public function testSerialize(): void
    {
        $payment = new PaymentParams(
            123,
            'test-payment-123',
            Money::fromMajor(10, 'USD')
        );

        $payment->accountToken = 'account-token';
        $payment->operationType = PaymentParams::OPERATION_TYPE_SALE;
        $payment->cssModalWrap = 'css-modal-wrap';
        $payment->forcePaymentMethod = 'card';
        $payment->forcePaymentGroup = 'openbanking';
        $payment->languageCode = 'EN';
        $payment->mode = PaymentParams::MODE_PURCHASE;
        $payment->targetElement = 'target-element';
        $payment->paymentExtraParam = 'payment-extra-param';
        $payment->paymentDescription = 'test payment';
        $payment->regionCode = 'US';
        $payment->debtAccount = 'an9876170i';
        $payment->cardHolder = 'John Doe';
        $payment->uuid = 'Lm3V9lmykig2d51Z/2Yrnue9+o5GTkVvY/sRDLKAnSS+AagnGCJ1nsPg==';
        $payment->hide = 'card, cup-union';
        $payment->motoType = 2;
        $payment->styleId = 6123;
        $payment->closeOnMissclick = true;
        $payment->forceAcsNewWindow = false;
        $payment->allowPartialApproval = true;
        $payment->bookingInfo = ['room' => '101', 'nights' => 3];

        $receiptData = [
            'positions' => [
                [
                    'quantity' => 3,
                    'amount' => 10000,
                    'tax' => 18,
                    'tax_amount' => 1800,
                    'description' => 'Design frame'
                ]
            ],
            'total_tax_amount' => 1800,
            'common_tax' => 18,
        ];

        $payment->receiptData = $receiptData;

        $purchaseData = [
            'purchase_field_1' => 'purchase_value_1',
            'purchase_field_2' => 'purchase_value_2',
            'purchase_field_3' => 'purchase_value_3',
        ];

        $payment->purchaseData = $purchaseData;

        $paymentMethodsOptions = [
            'online_thailand_banks' => [
                'split_banks' => true
            ]
        ];

        $payment->paymentMethodsOptions = $paymentMethodsOptions;

        $paymentMerchantRisk = [
            'payment' => [
                'reorder' => '01',
                'preorder_purchase' => '01',
                'preorder_date' => '11-10-2022',
                'challenge_indicator' => '01',
                'challenge_window' => '01',
                'gift_card' => [
                    'amount' => 12345,
                    'currency' => 'USD',
                    'count' => 1
                ]
            ]
        ];
        $payment->paymentMerchantRisk = $paymentMerchantRisk;

        $additionalInfo = [
            'integration_metadata' => [
                'originators' => [
                    'moduleName' => 'test-module',
                    'moduleVersion' => '1.0.0',
                    'name' => 'TEST_STORE',
                    'session_reference' => '018b163d-0b83-7ba0-b837-da575d0ff824'
                ]
            ]
        ];

        $payment->additionalInfo = $additionalInfo;

        $payment->additionalParams = ['custom_field' => 'custom_value'];
        $payment->bestBefore = new DateTimeImmutable('2024-01-01T12:00:00+00:00');

        $payment->customer = new CustomerParams(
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

        $payment->billing = new BillingParams(
            '12345',
            'US',
            'FL',
            'DOR',
            'Miami',
            '824 NW 2nd AveMiami, FL 33136'
        );

        $payment->redirect = new RedirectParams(
            true,
            false,
            RedirectParams::REDIRECT_MODE_IFRAME,
            'https://redirect-fail-url',
            RedirectParams::REDIRECT_MODE_PARENT_PAGE,
            'https://redirect-success-url',
            RedirectParams::REDIRECT_MODE_PARENT_PAGE,
            'https://redirect-tokenize-url'
        );

        $payment->recipient = new RecipientParams(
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

        $payment->sender = new SenderParams(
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

        $payment->merchant = new MerchantParams(
            'https://callback-url.example.com',
            'test-merchant-descriptor',
            'merchant.example.com',
            0,
            'iframe',
            'https://fail-url.example.com',
            1,
            'parent_page',
            'https://return-url.example.com',
            2,
            'blank_page',
            'https://success-url.example.com',
            'test-merchant-data'
        );

        $payment->avs = new AvsParams(
            'WS13 6LG',
            '4 Breadmarket Street'
        );

        $payment->identifyDoc = new IdentifyDocParams(
            'GB',
            '6543234567'
        );

        $result = $this->serializer->serialize($payment);

        $this->assertSame(123, $result['project_id']);
        $this->assertSame('USD', $result['payment_currency']);
        $this->assertSame(1000, $result['payment_amount']);
        $this->assertSame('test-payment-123', $result['payment_id']);
        $this->assertSame('account-token', $result['account_token']);
        $this->assertSame('sale', $result['operation_type']);
        $this->assertSame('css-modal-wrap', $result['css_modal_wrap']);
        $this->assertSame('card', $result['force_payment_method']);
        $this->assertSame('openbanking', $result['force_payment_group']);
        $this->assertSame('EN', $result['language_code']);
        $this->assertSame('purchase', $result['mode']);
        $this->assertSame('target-element', $result['target_element']);
        $this->assertSame('payment-extra-param', $result['payment_extra_param']);
        $this->assertSame('test payment', $result['payment_description']);
        $this->assertSame('US', $result['region_code']);
        $this->assertSame('an9876170i', $result['debt_account']);
        $this->assertSame('John Doe', $result['card_holder']);
        $this->assertSame('Lm3V9lmykig2d51Z/2Yrnue9+o5GTkVvY/sRDLKAnSS+AagnGCJ1nsPg==', $result['uuid']);
        $this->assertSame('card, cup-union', $result['hide']);
        $this->assertSame(2, $result['moto_type']);
        $this->assertSame(6123, $result['style_id']);
        $this->assertSame(1, $result['close_on_missclick']);
        $this->assertSame(0, $result['force_acs_new_window']);
        $this->assertSame(1, $result['allow_partial_approval']);
        $this->assertSame(1, $result['redirect']);
        $this->assertSame(0, $result['redirect_on_mobile']);
        $this->assertSame(
            base64_encode('{"room":"101","nights":3}'),
            $result['booking_info'],
        );
        $this->assertSame(base64_encode(json_encode($receiptData)), $result['receipt_data']);
        $this->assertSame(base64_encode(json_encode($purchaseData)), $result['purchase_data']);
        $this->assertSame(json_encode($paymentMethodsOptions), $result['payment_methods_options']);
        $this->assertSame(base64_encode(json_encode($paymentMerchantRisk)), $result['payment_merchant_risk']);
        $this->assertSame(json_encode($additionalInfo), $result['additional_info']);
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
        $this->assertSame('DOR', $result['billing_region_code']);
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

        // Merchant
        $this->assertSame('https://callback-url.example.com', $result['merchant_callback_url']);
        $this->assertSame('test-merchant-descriptor', $result['merchant_descriptor']);
        $this->assertSame('merchant.example.com', $result['merchant_domain']);
        $this->assertSame(0, $result['merchant_fail_enabled']);
        $this->assertSame('iframe', $result['merchant_fail_redirect_mode']);
        $this->assertSame('https://fail-url.example.com', $result['merchant_fail_url']);
        $this->assertSame(1, $result['merchant_return_enabled']);
        $this->assertSame('parent_page', $result['merchant_return_redirect_mode']);
        $this->assertSame('https://return-url.example.com', $result['merchant_return_url']);
        $this->assertSame(2, $result['merchant_success_enabled']);
        $this->assertSame('blank_page', $result['merchant_success_redirect_mode']);
        $this->assertSame('https://success-url.example.com', $result['merchant_success_url']);
        $this->assertSame('test-merchant-data', $result['merchant_data']);

        // Avs
        $this->assertSame('WS13 6LG', $result['avs_post_code']);
        $this->assertSame('4 Breadmarket Street', $result['avs_street_address']);

        // Identify Doc
        $this->assertSame('GB', $result['identify_doc_issue_country']);
        $this->assertSame('6543234567', $result['identify_doc_number']);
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

        $payment = new PaymentParams(1);
        $payment->recurring = $recurring;

        $result = $this->serializer->serialize($payment);

        $this->assertSame(
            '{"register":true,"type":"R","period":"M","amount":500,"interval":5,"time":"10:30:30","start_date":"31-12-2026","expiry_day":20,"expiry_month":1,"expiry_year":2027,"scheduled_payment_id":"scheduled-payment-id"}',
            $result['recurring'],
        );
    }

    public function testSerializeWithCustomInterfaceType(): void
    {
        $payment = new PaymentParams(
            123,
            'test-payment-123',
            Money::fromMajor(10, 'USD')
        );

        $payment->interfaceType = [
            'id' => 777,
            'other-field' => 'other-value'
        ];

        $result = $this->serializer->serialize($payment);

        $this->assertSame(123, $result['project_id']);
        $this->assertSame('USD', $result['payment_currency']);
        $this->assertSame(1000, $result['payment_amount']);
        $this->assertSame('test-payment-123', $result['payment_id']);
        $this->assertSame('{"id":777,"other-field":"other-value"}', $result['interface_type']);
    }

    public function testSerializeMalformedJson(): void
    {
        $payment = new PaymentParams(
            123,
            'test-payment-123',
            Money::fromMajor(10, 'USD'),
        );

        $payment->additionalInfo = ['param' => "\xB1\x31"];

        try {
            $this->serializer->serialize($payment);
            $this->fail('Expected SerializationException was not thrown');
        } catch (SerializationException $e) {
            $this->assertStringContainsString('Could not encode field as JSON', $e->getMessage());
            $this->assertInstanceOf(JsonException::class, $e->getPrevious());
        }
    }
}
