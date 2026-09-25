<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\Money;
use Ecommpay\PaymentPage\Validation\PaymentParamsValidator;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\PaymentPage\Dto\RecurringParams;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class PaymentParamsValidatorTest extends TestCase
{
    private PaymentParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new PaymentParamsValidator();
    }

    private function createValidPaymentParams(): PaymentParams
    {
        $params = new PaymentParams(123, 'order-123', Money::fromMajor(10, 'USD'));
        $params->operationType = PaymentParams::OPERATION_TYPE_SALE;
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->languageCode = 'en';
        $params->customerPhone = '1234567890';
        $params->regionCode = 'US';
        $params->customerCountry = 'US';
        $params->billingCountry = 'US';
        $params->customerDayOfBirth = '15-06-1990';
        $params->redirectFailMode = PaymentParams::REDIRECT_MODE_IFRAME;
        $params->redirectSuccessMode = PaymentParams::REDIRECT_MODE_IFRAME;
        $params->redirectTokenizeMode = PaymentParams::REDIRECT_MODE_IFRAME;
        $params->paymentDescription = 'Order payment';
        $params->customerFirstName = 'John';
        $params->customerLastName = 'Doe';
        $params->customerEmail = 'john@example.com';
        $params->customerState = 'CA';
        $params->customerCity = 'Los Angeles';

        return $params;
    }

    private function getErrorsFromValidation(PaymentParams $params): array
    {
        try {
            $this->validator->validate($params);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    // Happy path
    public function testDoesNotThrowForFullyValidPaymentParams(): void
    {
        $this->validator->validate($this->createValidPaymentParams());

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenMoneyIsMissingAndModeIsNotTokenize(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->paymentId = null;
        $params->money = null;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('money', $errors);
        $this->assertSame(['money is required'], $errors['money']);
        $this->assertSame(['paymentId is required'], $errors['paymentId']);
    }

    public function testDoesNotRequireMoneyWhenModeIsCardTokenize(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = PaymentParams::MODE_CARD_TOKENIZE;
        $params->customerId = 'john';
        $params->money = null;
        $params->paymentId = null;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenPaymentIdExceedsMaxLength(): void
    {
        $params = $this->createValidPaymentParams();
        $params->paymentId = str_repeat('a', 256);

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('paymentId', $errors);
        $this->assertSame(
            ['paymentId must not be longer than 255 characters'],
            $errors['paymentId'],
        );
    }

    public function testPaymentIdStopsAtFirstFailingRuleInComposition(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->paymentId = null;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertSame(['paymentId is required'], $errors['paymentId']);
    }

    // --- operationType / mode: Choice ---

    public function testThrowsWhenOperationTypeIsNotInAllowedChoices(): void
    {
        $params = $this->createValidPaymentParams();
        $params->operationType = 'unknown';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('operationType', $errors);
        $this->assertSame(
            ['operationType must be one of: sale, auth'],
            $errors['operationType'],
        );
    }

    public function testThrowsWhenModeIsNotInAllowedChoices(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = 'invalid_mode';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('mode', $errors);
        $this->assertSame(
            ['mode must be one of: purchase, payout, card_verify, card_tokenize'],
            $errors['mode'],
        );
    }

    // --- languageCode: Regex ---

    /**
     * @dataProvider validLanguageCodeProvider
     */
    public function testAcceptsValidLanguageCode(string $code): void
    {
        $params = $this->createValidPaymentParams();
        $params->languageCode = $code;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function validLanguageCodeProvider(): array
    {
        return [
            'lowercase' => ['en'],
            'uppercase' => ['EN'],
            'zh-hant exact' => ['zh-hant'],
            'zh-hant upper case' => ['ZH-HANT'],
        ];
    }

    public function testThrowsCustomMessageWhenLanguageCodeIsInvalid(): void
    {
        $params = $this->createValidPaymentParams();
        $params->languageCode = 'eng';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('languageCode', $errors);
        $this->assertSame(
            ['languageCode must be a 2-letter ISO language code'],
            $errors['languageCode'],
        );
    }

    // --- customerPhone: Regex ---

    public function testThrowsCustomMessageWhenCustomerPhoneIsTooShort(): void
    {
        $params = $this->createValidPaymentParams();
        $params->customerPhone = '123';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('customerPhone', $errors);
        $this->assertSame(
            ['customerPhone must contain only digits and be between 4 and 24 characters long'],
            $errors['customerPhone'],
        );
    }

    public function testThrowsWhenCustomerPhoneContainsNonDigits(): void
    {
        $params = $this->createValidPaymentParams();
        $params->customerPhone = '123-456-7890';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('customerPhone', $errors);
    }

    /**
     * @dataProvider countryFieldProvider
     */
    public function testThrowsWhenCountryFieldIsInvalid(string $field): void
    {
        $params = $this->createValidPaymentParams();
        $params->{$field} = 'usa';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey($field, $errors);
        $this->assertSame(
            [sprintf('%s must be a valid ISO 3166-1 alpha-2 country code', $field)],
            $errors[$field],
        );
    }

    public function countryFieldProvider(): array
    {
        return [
            'regionCode' => ['regionCode'],
            'customerCountry' => ['customerCountry'],
            'billingCountry' => ['billingCountry'],
        ];
    }

    // --- customerDayOfBirth: DateFormat ---

    public function testThrowsWhenCustomerDayOfBirthDoesNotMatchFormat(): void
    {
        $params = $this->createValidPaymentParams();
        $params->customerDayOfBirth = '1990-06-15';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('customerDayOfBirth', $errors);
        $this->assertSame(
            ['customerDayOfBirth must match format d-m-Y'],
            $errors['customerDayOfBirth'],
        );
    }

    // --- redirect-modes: Choice ---

    /**
     * @dataProvider redirectModeFieldProvider
     */
    public function testThrowsWhenRedirectModeFieldIsInvalid(string $field): void
    {
        $params = $this->createValidPaymentParams();
        $params->{$field} = 'invalid_mode';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey($field, $errors);
    }

    public function redirectModeFieldProvider(): array
    {
        return [
            'redirectFailMode' => ['redirectFailMode'],
            'redirectSuccessMode' => ['redirectSuccessMode'],
            'redirectTokenizeMode' => ['redirectTokenizeMode'],
        ];
    }

    public function testRedirectTokenizeModeRejectsBlankPageUnlikeOtherRedirectModes(): void
    {
        $params = $this->createValidPaymentParams();
        $params->redirectTokenizeMode = PaymentParams::REDIRECT_MODE_BLANK_PAGE;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('redirectTokenizeMode', $errors);
    }

    public function testRedirectFailModeAcceptsBlankPage(): void
    {
        $params = $this->createValidPaymentParams();
        $params->redirectFailMode = PaymentParams::REDIRECT_MODE_BLANK_PAGE;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider maxLengthFieldProvider
     */
    public function testThrowsWhenMaxLengthFieldExceedsLimit(string $field): void
    {
        $params = $this->createValidPaymentParams();
        $params->{$field} = str_repeat('a', 256);

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey($field, $errors);
        $this->assertSame(
            [sprintf('%s must not be longer than 255 characters', $field)],
            $errors[$field],
        );
    }

    public function maxLengthFieldProvider(): array
    {
        return [
            'paymentDescription' => ['paymentDescription'],
            'customerFirstName' => ['customerFirstName'],
            'customerLastName' => ['customerLastName'],
            'customerState' => ['customerState'],
            'customerCity' => ['customerCity'],
        ];
    }

    public function testThrowsWhenCustomerEmailIsInvalid(): void
    {
        $params = $this->createValidPaymentParams();
        $params->customerEmail = 'not-an-email';

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('customerEmail', $errors);
        $this->assertSame(
            ['customerEmail must be a valid email'],
            $errors['customerEmail'],
        );
    }

    // --- recurring: Nested (not required) ---

    public function testDoesNotThrowWhenRecurringIsNull(): void
    {
        $params = $this->createValidPaymentParams();
        $params->recurring = null;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testPropagatesNestedRecurringErrorsWithCorrectPrefix(): void
    {
        $recurring = new RecurringParams();
        $recurring->type = 'INVALID_TYPE';

        $params = $this->createValidPaymentParams();
        $params->recurring = $recurring;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('recurring.type', $errors);
    }

    public function testDoesNotThrowWhenRecurringIsFullyValid(): void
    {
        $recurring = new RecurringParams();
        $recurring->type = RecurringParams::TYPE_REGULAR;
        $recurring->period = RecurringParams::PERIOD_MONTHLY;
        $recurring->amount = 100;
        $recurring->interval = 1;
        $recurring->expiryDay = 1;
        $recurring->expiryMonth = 1;
        $recurring->expiryYear = (int)date('Y') + 1;

        $params = $this->createValidPaymentParams();
        $params->recurring = $recurring;

        $this->validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testAccumulatesErrorsFromMultipleInvalidFieldsIncludingNested(): void
    {
        $recurring = new RecurringParams();
        $recurring->type = 'INVALID';

        $params = $this->createValidPaymentParams();
        $params->operationType = 'refund';
        $params->recurring = $recurring;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertArrayHasKey('operationType', $errors);
        $this->assertArrayHasKey('recurring.type', $errors);
    }

    public function testThrowsWhenCustomerIdIsMissingAndModeIsTokenize(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = PaymentParams::MODE_CARD_TOKENIZE;
        $params->customerId = null;
        $params->money = null;
        $params->paymentId = null;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertSame(['customerId is required'], $errors['customerId']);
    }

    public function testThrowsWhenCustomerIdIsMissingAndModeIsPayout(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = PaymentParams::MODE_PAYOUT;
        $params->customerId = null;
        $params->money = null;
        $params->paymentId = null;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertSame(['customerId is required'], $errors['customerId']);
    }

    public function testThrowsWhenCustomerEmailIsMissingAndModeIsPayout(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = PaymentParams::MODE_PAYOUT;
        $params->customerId = 'john';
        $params->customerEmail = null;
        $params->money = null;
        $params->paymentId = null;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertSame(['customerEmail is required'], $errors['customerEmail']);
    }

    public function testThrowsWhenCustomerEmailIsInvalidAndModeIsPayout(): void
    {
        $params = $this->createValidPaymentParams();
        $params->mode = PaymentParams::MODE_PAYOUT;
        $params->customerId = 'john';
        $params->customerEmail = 'invalid-email';
        $params->money = null;
        $params->paymentId = null;

        $errors = $this->getErrorsFromValidation($params);

        $this->assertSame(['customerEmail must be a valid email'], $errors['customerEmail']);
    }
}
