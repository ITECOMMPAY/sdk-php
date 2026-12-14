<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage;

use Ecommpay\Money;
use Ecommpay\PaymentPage\PaymentPage;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\PaymentPage\Dto\RecurringParams;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class PaymentPageTest extends TestCase
{
    private function createMinimalValidPaymentParams(): PaymentParams
    {
        return new PaymentParams(1, 'test-payment-1', Money::fromMajor(10, 'USD'));
    }

    // Happy path
    public function testGeneratePaymentUrlReturnsUrlStartingWithDefaultBaseUrl(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidPaymentParams());

        $this->assertStringStartsWith('https://paymentpage.ecommpay.com/payment?', $url);
    }

    public function testGeneratePaymentUrlIncludesSignatureParam(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidPaymentParams());

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertArrayHasKey('signature', $parsedQuery);
        $this->assertNotSame('', $parsedQuery['signature']);
    }

    public function testGeneratePaymentUrlIncludesSerializedParamsFields(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $params = $this->createMinimalValidPaymentParams();
        $params->paymentDescription = 'Test payment';

        $url = $paymentPage->generatePaymentUrl($params);

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('1', $parsedQuery['project_id']);
        $this->assertSame('Test payment', $parsedQuery['payment_description']);
        $this->assertArrayHasKey('interface_type', $parsedQuery);
    }

    public function testGeneratePaymentUrlIncludesFullPurchaseParams(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $params = new PaymentParams(1, 'order-123', Money::fromMajor(10, 'USD'));
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->operationType = PaymentParams::OPERATION_TYPE_SALE;

        $url = $paymentPage->generatePaymentUrl($params);

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('1000', $parsedQuery['payment_amount']);
        $this->assertSame('order-123', $parsedQuery['payment_id']);
        $this->assertSame('USD', $parsedQuery['payment_currency']);
    }

    public function testGeneratePaymentUrlUsesCustomBaseUrlWhenProvided(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');
        $paymentPage->setBaseUrl('https://custom.example.com');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidPaymentParams());

        $this->assertStringStartsWith('https://custom.example.com/payment?', $url);
    }

    public function testGeneratePaymentUrlStripsTrailingSlashFromCustomBaseUrl(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');
        $paymentPage->setBaseUrl('https://custom.example.com/');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidPaymentParams());

        $this->assertStringStartsWith('https://custom.example.com/payment?', $url);
        $this->assertStringNotContainsString('.com//payment', $url);
    }

    public function testGeneratePaymentUrlThrowsValidationExceptionWhenProjectIdIsMissing(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $this->expectException(ValidationException::class);

        $paymentPage->generatePaymentUrl(new PaymentParams(0));
    }

    public function testGeneratePaymentUrlThrowsValidationExceptionWhenPaymentAmountMissingAndModeIsNotTokenize(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_PURCHASE;

        $this->expectException(ValidationException::class);

        $paymentPage->generatePaymentUrl($params);
    }

    public function testGeneratePaymentUrlThrowsValidationExceptionForNestedRecurringErrors(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $recurring = new RecurringParams();
        $recurring->type = 'INVALID_TYPE';

        $params = $this->createMinimalValidPaymentParams();
        $params->recurring = $recurring;

        try {
            $paymentPage->generatePaymentUrl($params);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('recurring.type', $errors);
        }
    }

    public function testGeneratePaymentUrlMergesAdditionalParamsIntoQueryString(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $params = $this->createMinimalValidPaymentParams();
        $params->additionalParams = ['custom_field' => 'custom_value'];

        $url = $paymentPage->generatePaymentUrl($params);

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('custom_value', $parsedQuery['custom_field']);
    }

    public function testGeneratePaymentUrlProducesDifferentSignatureWhenIgnoredParamsDiffer(): void
    {
        $paramsA = $this->createMinimalValidPaymentParams();
        $paramsA->paymentDescription = 'Description A';

        $paramsB = $this->createMinimalValidPaymentParams();
        $paramsB->paymentDescription = 'Description B';

        $paymentPage = new PaymentPage('test-secret-key');

        $urlA = $paymentPage->generatePaymentUrl($paramsA);
        $urlB = $paymentPage->generatePaymentUrl($paramsB);

        $queryA = [];
        $queryB = [];
        parse_str(parse_url($urlA, PHP_URL_QUERY), $queryA);
        parse_str(parse_url($urlB, PHP_URL_QUERY), $queryB);

        $this->assertNotSame($queryA['signature'], $queryB['signature']);
    }

    public function testGeneratePaymentUrlProducesSameSignatureForIdenticalParams(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $params = $this->createMinimalValidPaymentParams();

        $urlA = $paymentPage->generatePaymentUrl($params);
        $urlB = $paymentPage->generatePaymentUrl($params);

        $queryA = [];
        $queryB = [];
        parse_str(parse_url($urlA, PHP_URL_QUERY), $queryA);
        parse_str(parse_url($urlB, PHP_URL_QUERY), $queryB);

        $this->assertSame($queryA['signature'], $queryB['signature']);
    }

    public function testGeneratePaymentUrlWithSemicolonsRemoved(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');
        $params = $this->createMinimalValidPaymentParams();
        $params->paymentDescription = 'description;';
        $params->paymentExtraParam = 'extra_;param;';

        $url = $paymentPage->generatePaymentUrl($params);

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('description', $parsedQuery['payment_description']);
        $this->assertSame('extra_param', $parsedQuery['payment_extra_param']);
    }
}
