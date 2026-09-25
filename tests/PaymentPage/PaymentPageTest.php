<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage;

use Ecommpay\Money;
use Ecommpay\PaymentPage\PaymentPage;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;
use Ecommpay\PaymentPage\Dto\Recurring;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class PaymentPageTest extends TestCase
{
    private function createMinimalValidRequest(): PaymentPageRequest
    {
        return new PaymentPageRequest(1, 'test-payment-1', Money::fromMajor(10, 'USD'));
    }

    // Happy path
    public function testGeneratePaymentUrlReturnsUrlStartingWithDefaultBaseUrl(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidRequest());

        $this->assertStringStartsWith('https://paymentpage.ecommpay.com/payment?', $url);
    }

    public function testGeneratePaymentUrlIncludesSignatureParam(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidRequest());

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertArrayHasKey('signature', $parsedQuery);
        $this->assertNotSame('', $parsedQuery['signature']);
    }

    public function testGeneratePaymentUrlIncludesSerializedRequestFields(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $request = $this->createMinimalValidRequest();
        $request->paymentDescription = 'Test payment';

        $url = $paymentPage->generatePaymentUrl($request);

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('1', $parsedQuery['project_id']);
        $this->assertSame('Test payment', $parsedQuery['payment_description']);
        $this->assertArrayHasKey('interface_type', $parsedQuery);
    }

    public function testGeneratePaymentUrlIncludesFullPurchaseRequestFields(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $request = new PaymentPageRequest(1, 'order-123', Money::fromMajor(10, 'USD'));
        $request->mode = PaymentPageRequest::MODE_PURCHASE;
        $request->operationType = PaymentPageRequest::OPERATION_TYPE_SALE;

        $url = $paymentPage->generatePaymentUrl($request);

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('1000', $parsedQuery['payment_amount']);
        $this->assertSame('order-123', $parsedQuery['payment_id']);
        $this->assertSame('USD', $parsedQuery['payment_currency']);
    }

    public function testGeneratePaymentUrlUsesCustomBaseUrlWhenProvided(): void
    {
        $paymentPage = new PaymentPage('test-secret-key', 'https://custom.example.com');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidRequest());

        $this->assertStringStartsWith('https://custom.example.com/payment?', $url);
    }

    public function testGeneratePaymentUrlStripsTrailingSlashFromCustomBaseUrl(): void
    {
        $paymentPage = new PaymentPage('test-secret-key', 'https://custom.example.com/');

        $url = $paymentPage->generatePaymentUrl($this->createMinimalValidRequest());

        $this->assertStringStartsWith('https://custom.example.com/payment?', $url);
        $this->assertStringNotContainsString('.com//payment', $url);
    }

    public function testGeneratePaymentUrlThrowsValidationExceptionWhenProjectIdIsMissing(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $this->expectException(ValidationException::class);

        $paymentPage->generatePaymentUrl(new PaymentPageRequest(0));
    }

    public function testGeneratePaymentUrlThrowsValidationExceptionWhenPaymentAmountMissingAndModeIsNotTokenize(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $request = new PaymentPageRequest(1);
        $request->mode = PaymentPageRequest::MODE_PURCHASE;

        $this->expectException(ValidationException::class);

        $paymentPage->generatePaymentUrl($request);
    }

    public function testGeneratePaymentUrlThrowsValidationExceptionForNestedRecurringErrors(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $recurring = new Recurring();
        $recurring->type = 'INVALID_TYPE';

        $request = $this->createMinimalValidRequest();
        $request->recurring = $recurring;

        try {
            $paymentPage->generatePaymentUrl($request);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('recurring.type', $errors);
        }
    }

    public function testGeneratePaymentUrlMergesAdditionalParamsIntoQueryString(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $request = $this->createMinimalValidRequest();
        $request->additionalParams = ['custom_field' => 'custom_value'];

        $url = $paymentPage->generatePaymentUrl($request);

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('custom_value', $parsedQuery['custom_field']);
    }

    public function testGeneratePaymentUrlProducesDifferentSignatureWhenIgnoredParamsDiffer(): void
    {
        $requestA = $this->createMinimalValidRequest();
        $requestA->paymentDescription = 'Description A';

        $requestB = $this->createMinimalValidRequest();
        $requestB->paymentDescription = 'Description B';

        $paymentPage = new PaymentPage('test-secret-key');

        $urlA = $paymentPage->generatePaymentUrl($requestA);
        $urlB = $paymentPage->generatePaymentUrl($requestB);

        $queryA = [];
        $queryB = [];
        parse_str(parse_url($urlA, PHP_URL_QUERY), $queryA);
        parse_str(parse_url($urlB, PHP_URL_QUERY), $queryB);

        $this->assertNotSame($queryA['signature'], $queryB['signature']);
    }

    public function testGeneratePaymentUrlProducesSameSignatureForIdenticalRequests(): void
    {
        $paymentPage = new PaymentPage('test-secret-key');

        $request = $this->createMinimalValidRequest();

        $urlA = $paymentPage->generatePaymentUrl($request);
        $urlB = $paymentPage->generatePaymentUrl($request);

        $queryA = [];
        $queryB = [];
        parse_str(parse_url($urlA, PHP_URL_QUERY), $queryA);
        parse_str(parse_url($urlB, PHP_URL_QUERY), $queryB);

        $this->assertSame($queryA['signature'], $queryB['signature']);
    }
}
