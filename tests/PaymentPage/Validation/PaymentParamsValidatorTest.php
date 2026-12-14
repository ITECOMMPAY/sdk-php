<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Validation\PaymentParamsValidator;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\PaymentPage\Dto\BillingParams;
use Ecommpay\PaymentPage\Dto\CustomerParams;
use Ecommpay\PaymentPage\Dto\RedirectParams;
use Ecommpay\Exception\ValidationException;
use Ecommpay\Money;
use PHPUnit\Framework\TestCase;

class PaymentParamsValidatorTest extends TestCase
{
    private PaymentParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new PaymentParamsValidator();
    }

    private function createMinimalPurchaseParams(): PaymentParams
    {
        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->operationType = PaymentParams::OPERATION_TYPE_SALE;
        $params->paymentId = 'payment-123';
        $params->money = Money::fromMinor(1000, 'USD');

        return $params;
    }

    private function getErrors(PaymentParams $params): array
    {
        try {
            $this->validator->validate($params);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    public function testDoesNotThrowForFullyValidPurchaseParams(): void
    {
        $this->validator->validate($this->createMinimalPurchaseParams());

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenProjectIdIsBelowMinimum(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->projectId = 0;

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('projectId', $errors);
        $this->assertSame(['projectId must be greater than or equal to 1'], $errors['projectId']);
    }

    public function testThrowsWhenMoneyIsMissingAndModeIsPurchase(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->money = null;

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('money', $errors);
        $this->assertSame(['money is required'], $errors['money']);
    }

    public function testDoesNotRequireMoneyWhenModeIsCardTokenize(): void
    {
        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_CARD_TOKENIZE;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenPaymentIdIsMissingAndModeIsNotTokenize(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->paymentId = null;

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('paymentId', $errors);
        $this->assertSame(['paymentId is required'], $errors['paymentId']);
    }

    public function testThrowsWhenPaymentIdExceedsMaxLength(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->paymentId = str_repeat('a', 256);

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('paymentId', $errors);
        $this->assertSame(['paymentId must not be longer than 255 characters'], $errors['paymentId']);
    }

    public function testThrowsWhenOperationTypeIsInvalid(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->operationType = 'refund';

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('operationType', $errors);
    }

    public function testThrowsWhenModeIsInvalid(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->mode = 'invalid_mode';

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('mode', $errors);
    }

    public function testThrowsWhenLanguageCodeIsInvalid(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->languageCode = 'eng';

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('languageCode', $errors);
    }

    public function testThrowsWhenRegionCodeIsInvalid(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->regionCode = 'usa';

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('regionCode', $errors);
    }

    public function testThrowsWhenDebtAccountIsNotAlphanumeric(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->debtAccount = 'invalid account!';

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('debtAccount', $errors);
        $this->assertSame(
            ['debtAccount must be alphanumeric and up to 10 characters long'],
            $errors['debtAccount']
        );
    }

    public function testThrowsWhenDebtAccountExceedsTenCharacters(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->debtAccount = 'abcdefghijk';

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('debtAccount', $errors);
    }

    public function testAcceptsValidDebtAccount(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->debtAccount = 'ABC123';

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenCardHolderExceedsMaxLength(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->cardHolder = str_repeat('a', 256);

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('cardHolder', $errors);
        $this->assertSame(['cardHolder must not be longer than 255 characters'], $errors['cardHolder']);
    }

    public function testThrowsWhenUuidExceedsMaxLength(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->uuid = str_repeat('a', 65);

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('uuid', $errors);
        $this->assertSame(['uuid must not be longer than 64 characters'], $errors['uuid']);
    }

    public function testAcceptsUuidAtExactlyMaxLength(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->uuid = str_repeat('a', 64);

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenMotoTypeIsNotInAllowedChoices(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->motoType = 3;

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('motoType', $errors);
        $this->assertSame(['motoType must be one of: 1, 2'], $errors['motoType']);
    }

    /**
     * @dataProvider validMotoTypeProvider
     */
    public function testAcceptsValidMotoTypeValues(int $value): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->motoType = $value;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function validMotoTypeProvider(): array
    {
        return [
            'type 1' => [1],
            'type 2' => [2],
        ];
    }

    public function testThrowsWhenPaymentDescriptionExceedsMaxLength(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->paymentDescription = str_repeat('a', 256);

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('paymentDescription', $errors);
    }

    public function testDoesNotThrowWhenBillingIsNull(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->billing = null;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testPropagatesNestedBillingErrorWithCorrectPrefix(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->billing = new BillingParams(null, 'invalid');

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('billing.country', $errors);
    }

    public function testPropagatesNestedRedirectErrorWithCorrectPrefix(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $redirect = new RedirectParams();
        $redirect->redirectFailMode = 'invalid';
        $params->redirect = $redirect;

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('redirect.redirectFailMode', $errors);
    }

    public function testPropagatesNestedCustomerCountryErrorWithCorrectPrefix(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->customer = new CustomerParams(null, null, null, null, null, 'invalid');

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('customer.country', $errors);
    }

    public function testDoesNotThrowWhenCustomerIsFullyValid(): void
    {
        $customer = new CustomerParams();
        $customer->firstName = 'John';
        $customer->country = 'US';

        $params = $this->createMinimalPurchaseParams();
        $params->customer = $customer;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testAccumulatesErrorsFromMultipleTopLevelAndNestedFields(): void
    {
        $params = $this->createMinimalPurchaseParams();
        $params->projectId = 0;
        $params->mode = 'invalid_mode';
        $params->billing = new BillingParams(null, 'invalid');

        $errors = $this->getErrors($params);

        $this->assertArrayHasKey('projectId', $errors);
        $this->assertArrayHasKey('mode', $errors);
        $this->assertArrayHasKey('billing.country', $errors);
    }
}
