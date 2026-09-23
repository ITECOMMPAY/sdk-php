<?php

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Validation\PaymentPageRequestValidator;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;
use Ecommpay\PaymentPage\Dto\Recurring;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class PaymentPageRequestValidatorTest extends TestCase
{
    private PaymentPageRequestValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new PaymentPageRequestValidator();
    }

    private function createValidRequest(): PaymentPageRequest
    {
        $request = new PaymentPageRequest();
        $request->projectId = 123;
        $request->paymentAmount = 1000;
        $request->paymentId = 'order-123';
        $request->paymentCurrency = 'USD';
        $request->operationType = PaymentPageRequest::OPERATION_TYPE_SALE;
        $request->mode = PaymentPageRequest::MODE_PURCHASE;
        $request->languageCode = 'en';
        $request->customerPhone = '1234567890';
        $request->regionCode = 'US';
        $request->customerCountry = 'US';
        $request->billingCountry = 'US';
        $request->customerDayOfBirth = '15-06-1990';
        $request->redirectFailMode = PaymentPageRequest::REDIRECT_MODE_IFRAME;
        $request->redirectSuccessMode = PaymentPageRequest::REDIRECT_MODE_IFRAME;
        $request->redirectTokenizeMode = PaymentPageRequest::REDIRECT_MODE_IFRAME;
        $request->paymentDescription = 'Order payment';
        $request->customerFirstName = 'John';
        $request->customerLastName = 'Doe';
        $request->customerEmail = 'john@example.com';
        $request->customerState = 'CA';
        $request->customerCity = 'Los Angeles';

        return $request;
    }

    private function getErrorsFromValidation(PaymentPageRequest $request): array
    {
        try {
            $this->validator->validate($request);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    // Happy path
    public function testDoesNotThrowForFullyValidRequest(): void
    {
        $this->validator->validate($this->createValidRequest());

        $this->addToAssertionCount(1);
    }

    // Project ID is always required
    public function testThrowsWhenProjectIdIsMissing(): void
    {
        $request = $this->createValidRequest();
        $request->projectId = null;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('projectId', $errors);
        $this->assertSame(['projectId is required'], $errors['projectId']);
    }

    public function testThrowsWhenPaymentAmountIsMissingAndModeIsNotTokenize(): void
    {
        $request = $this->createValidRequest();
        $request->mode = PaymentPageRequest::MODE_PURCHASE;
        $request->paymentAmount = null;
        $request->paymentId = null;
        $request->paymentCurrency = null;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('paymentAmount', $errors);
        $this->assertSame(['paymentAmount is required'], $errors['paymentAmount']);
        $this->assertSame(['paymentId is required'], $errors['paymentId']);
        $this->assertSame(['paymentCurrency is required'], $errors['paymentCurrency']);
    }

    public function testDoesNotRequirePaymentAmountWhenModeIsCardTokenize(): void
    {
        $request = $this->createValidRequest();
        $request->mode = PaymentPageRequest::MODE_CARD_TOKENIZE;
        $request->customerId = 'john';
        $request->paymentAmount = null;
        $request->paymentId = null;
        $request->paymentCurrency = null;

        $this->validator->validate($request);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenPaymentIdExceedsMaxLength(): void
    {
        $request = $this->createValidRequest();
        $request->paymentId = str_repeat('a', 256);

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('paymentId', $errors);
        $this->assertSame(
            ['paymentId must not be longer than 255 characters'],
            $errors['paymentId'],
        );
    }

    public function testPaymentIdStopsAtFirstFailingRuleInComposition(): void
    {
        $request = $this->createValidRequest();
        $request->mode = PaymentPageRequest::MODE_PURCHASE;
        $request->paymentId = null;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertSame(['paymentId is required'], $errors['paymentId']);
    }

    public function testThrowsWhenPaymentCurrencyIsInvalidFormat(): void
    {
        $request = $this->createValidRequest();
        $request->paymentCurrency = 'US';

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('paymentCurrency', $errors);
        $this->assertSame(
            ['paymentCurrency must be a valid ISO 4217 currency code'],
            $errors['paymentCurrency'],
        );
    }

    // --- operationType / mode: Choice ---

    public function testThrowsWhenOperationTypeIsNotInAllowedChoices(): void
    {
        $request = $this->createValidRequest();
        $request->operationType = 'unknown';

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('operationType', $errors);
        $this->assertSame(
            ['operationType must be one of: sale, auth'],
            $errors['operationType'],
        );
    }

    public function testThrowsWhenModeIsNotInAllowedChoices(): void
    {
        $request = $this->createValidRequest();
        $request->mode = 'invalid_mode';

        $errors = $this->getErrorsFromValidation($request);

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
        $request = $this->createValidRequest();
        $request->languageCode = $code;

        $this->validator->validate($request);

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
        $request = $this->createValidRequest();
        $request->languageCode = 'eng';

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('languageCode', $errors);
        $this->assertSame(
            ['languageCode must be a 2-letter ISO language code'],
            $errors['languageCode'],
        );
    }

    // --- customerPhone: Regex ---

    public function testThrowsCustomMessageWhenCustomerPhoneIsTooShort(): void
    {
        $request = $this->createValidRequest();
        $request->customerPhone = '123';

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('customerPhone', $errors);
        $this->assertSame(
            ['customerPhone must contain only digits and be between 4 and 24 characters long'],
            $errors['customerPhone'],
        );
    }

    public function testThrowsWhenCustomerPhoneContainsNonDigits(): void
    {
        $request = $this->createValidRequest();
        $request->customerPhone = '123-456-7890';

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('customerPhone', $errors);
    }

    /**
     * @dataProvider countryFieldProvider
     */
    public function testThrowsWhenCountryFieldIsInvalid(string $field): void
    {
        $request = $this->createValidRequest();
        $request->{$field} = 'usa';

        $errors = $this->getErrorsFromValidation($request);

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
        $request = $this->createValidRequest();
        $request->customerDayOfBirth = '1990-06-15';

        $errors = $this->getErrorsFromValidation($request);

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
        $request = $this->createValidRequest();
        $request->{$field} = 'invalid_mode';

        $errors = $this->getErrorsFromValidation($request);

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
        $request = $this->createValidRequest();
        $request->redirectTokenizeMode = PaymentPageRequest::REDIRECT_MODE_BLANK_PAGE;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('redirectTokenizeMode', $errors);
    }

    public function testRedirectFailModeAcceptsBlankPage(): void
    {
        $request = $this->createValidRequest();
        $request->redirectFailMode = PaymentPageRequest::REDIRECT_MODE_BLANK_PAGE;

        $this->validator->validate($request);

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider maxLengthFieldProvider
     */
    public function testThrowsWhenMaxLengthFieldExceedsLimit(string $field): void
    {
        $request = $this->createValidRequest();
        $request->{$field} = str_repeat('a', 256);

        $errors = $this->getErrorsFromValidation($request);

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
        $request = $this->createValidRequest();
        $request->customerEmail = 'not-an-email';

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('customerEmail', $errors);
        $this->assertSame(
            ['customerEmail must be a valid email'],
            $errors['customerEmail'],
        );
    }

    // --- recurring: Nested (not required) ---

    public function testDoesNotThrowWhenRecurringIsNull(): void
    {
        $request = $this->createValidRequest();
        $request->recurring = null;

        $this->validator->validate($request);

        $this->addToAssertionCount(1);
    }

    public function testPropagatesNestedRecurringErrorsWithCorrectPrefix(): void
    {
        $recurring = new Recurring();
        $recurring->type = 'INVALID_TYPE';

        $request = $this->createValidRequest();
        $request->recurring = $recurring;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('recurring.type', $errors);
    }

    public function testDoesNotThrowWhenRecurringIsFullyValid(): void
    {
        $recurring = new Recurring();
        $recurring->type = Recurring::TYPE_REGULAR;
        $recurring->period = Recurring::PERIOD_MONTHLY;
        $recurring->amount = 100;
        $recurring->interval = 1;
        $recurring->expiryDay = 1;
        $recurring->expiryMonth = 1;
        $recurring->expiryYear = (int)date('Y') + 1;

        $request = $this->createValidRequest();
        $request->recurring = $recurring;

        $this->validator->validate($request);

        $this->addToAssertionCount(1);
    }

    public function testAccumulatesErrorsFromMultipleInvalidFieldsIncludingNested(): void
    {
        $recurring = new Recurring();
        $recurring->type = 'INVALID';

        $request = $this->createValidRequest();
        $request->projectId = null;
        $request->operationType = 'refund';
        $request->recurring = $recurring;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertArrayHasKey('projectId', $errors);
        $this->assertArrayHasKey('operationType', $errors);
        $this->assertArrayHasKey('recurring.type', $errors);
    }

    public function testThrowsWhenCustomerIdIsMissingAndModeIsTokenize(): void
    {
        $request = $this->createValidRequest();
        $request->mode = PaymentPageRequest::MODE_CARD_TOKENIZE;
        $request->customerId = null;
        $request->paymentAmount = null;
        $request->paymentId = null;
        $request->paymentCurrency = null;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertSame(['customerId is required'], $errors['customerId']);
    }

    public function testThrowsWhenCustomerIdIsMissingAndModeIsPayout(): void
    {
        $request = $this->createValidRequest();
        $request->mode = PaymentPageRequest::MODE_PAYOUT;
        $request->customerId = null;
        $request->paymentAmount = null;
        $request->paymentId = null;
        $request->paymentCurrency = null;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertSame(['customerId is required'], $errors['customerId']);
    }

    public function testThrowsWhenCustomerEmailIsMissingAndModeIsPayout(): void
    {
        $request = $this->createValidRequest();
        $request->mode = PaymentPageRequest::MODE_PAYOUT;
        $request->customerId = 'john';
        $request->customerEmail = null;
        $request->paymentAmount = null;
        $request->paymentId = null;
        $request->paymentCurrency = null;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertSame(['customerEmail is required'], $errors['customerEmail']);
    }

    public function testThrowsWhenCustomerEmailIsInvalidAndModeIsPayout(): void
    {
        $request = $this->createValidRequest();
        $request->mode = PaymentPageRequest::MODE_PAYOUT;
        $request->customerId = 'john';
        $request->customerEmail = 'invalid-email';
        $request->paymentAmount = null;
        $request->paymentId = null;
        $request->paymentCurrency = null;

        $errors = $this->getErrorsFromValidation($request);

        $this->assertSame(['customerEmail must be a valid email'], $errors['customerEmail']);
    }
}
