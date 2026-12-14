<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Validation\CustomerParamsValidator;
use Ecommpay\PaymentPage\Validation\PaymentParamsValidator;
use Ecommpay\PaymentPage\Dto\CustomerParams;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;
use Ecommpay\Money;

class CustomerParamsValidatorTest extends TestCase
{
    private CustomerParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new CustomerParamsValidator();
    }

    private function getErrors(CustomerParams $customer): array
    {
        try {
            $this->validator->validate($customer);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    public function testDoesNotThrowWhenAllFieldsAreNull(): void
    {
        $this->validator->validate(new CustomerParams());

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenPhoneContainsNonDigits(): void
    {
        $customer = new CustomerParams(null, null, null, '123-456-7890');

        $errors = $this->getErrors($customer);

        $this->assertArrayHasKey('phone', $errors);
        $this->assertSame(
            ['phone must contain only digits and be between 4 and 24 characters long'],
            $errors['phone']
        );
    }

    public function testAcceptsValidPhone(): void
    {
        $customer = new CustomerParams(null, null, null, '1234567890');

        $this->validator->validate($customer);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenCountryIsInvalid(): void
    {
        $customer = new CustomerParams(null, null, null, null, null, 'usa');

        $errors = $this->getErrors($customer);

        $this->assertArrayHasKey('country', $errors);
    }

    public function testThrowsWhenDayOfBirthDoesNotMatchFormat(): void
    {
        $customer = new CustomerParams();
        $customer->dayOfBirth = '1990-06-15';

        $errors = $this->getErrors($customer);

        $this->assertArrayHasKey('dayOfBirth', $errors);
        $this->assertSame(['dayOfBirth must match format d-m-Y'], $errors['dayOfBirth']);
    }

    public function testAcceptsValidDayOfBirth(): void
    {
        $customer = new CustomerParams();
        $customer->dayOfBirth = '15-06-1990';

        $this->validator->validate($customer);

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider maxLength255FieldProvider
     */
    public function testThrowsWhenFieldExceedsMaxLength255(string $field): void
    {
        $customer = new CustomerParams();
        $customer->{$field} = str_repeat('a', 256);

        $errors = $this->getErrors($customer);

        $this->assertArrayHasKey($field, $errors);
        $this->assertSame(
            [sprintf('%s must not be longer than 255 characters', $field)],
            $errors[$field]
        );
    }

    public function maxLength255FieldProvider(): array
    {
        return [
            'firstName' => ['firstName'],
            'lastName' => ['lastName'],
            'state' => ['state'],
            'city' => ['city'],
            'address' => ['address'],
            'birthplace' => ['birthplace'],
            'identificationLevel' => ['identificationLevel'],
            'middleName' => ['middleName'],
            'street' => ['street'],
        ];
    }

    public function testAcceptsFieldAtExactly255Characters(): void
    {
        $customer = new CustomerParams();
        $customer->middleName = str_repeat('a', 255);

        $this->validator->validate($customer);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenZipExceedsMaxLengthOfTen(): void
    {
        $customer = new CustomerParams();
        $customer->zip = str_repeat('1', 11);

        $errors = $this->getErrors($customer);

        $this->assertArrayHasKey('zip', $errors);
        $this->assertSame(['zip must not be longer than 10 characters'], $errors['zip']);
    }

    public function testAcceptsZipAtExactlyTenCharacters(): void
    {
        $customer = new CustomerParams();
        $customer->zip = str_repeat('1', 10);

        $this->validator->validate($customer);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenEmailFormatIsInvalid(): void
    {
        $customer = new CustomerParams();
        $customer->email = 'not-an-email';

        $errors = $this->getErrors($customer);

        $this->assertArrayHasKey('email', $errors);
        $this->assertSame(['email must be a valid email'], $errors['email']);
    }

    public function testCustomerIdIsRequiredWhenParentModeIsCardTokenize(): void
    {
        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_CARD_TOKENIZE;
        $params->customer = new CustomerParams();

        $validator = new PaymentParamsValidator();

        try {
            $validator->validate($params);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('customer.id', $errors);
            $this->assertSame(['id is required'], $errors['customer.id']);
        }
    }

    public function testCustomerIdIsRequiredWhenParentModeIsPayout(): void
    {
        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_PAYOUT;
        $params->paymentId = 'order-1';
        $params->customer = new CustomerParams();

        $validator = new PaymentParamsValidator();

        try {
            $validator->validate($params);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('customer.id', $errors);
        }
    }

    public function testCustomerIdIsNotRequiredWhenParentModeIsPurchase(): void
    {
        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->operationType = PaymentParams::OPERATION_TYPE_SALE;
        $params->paymentId = 'order-1';
        $params->money = Money::fromMinor(1000, 'USD');
        $params->customer = new CustomerParams();

        $validator = new PaymentParamsValidator();
        $validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testCustomerEmailIsRequiredWhenParentModeIsPayout(): void
    {
        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_PAYOUT;
        $params->paymentId = 'order-1';
        $params->customer = new CustomerParams('customer-1');

        $validator = new PaymentParamsValidator();

        try {
            $validator->validate($params);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            $errors = $e->getErrors();
            $this->assertArrayHasKey('customer.email', $errors);
            $this->assertSame(['email is required'], $errors['customer.email']);
        }
    }

    public function testCustomerEmailIsNotRequiredWhenParentModeIsPurchase(): void
    {
        $params = new PaymentParams(1);
        $params->mode = PaymentParams::MODE_PURCHASE;
        $params->operationType = PaymentParams::OPERATION_TYPE_SALE;
        $params->paymentId = 'order-1';
        $params->money = Money::fromMinor(1000, 'USD');
        $params->customer = new CustomerParams();

        $validator = new PaymentParamsValidator();
        $validator->validate($params);

        $this->addToAssertionCount(1);
    }

    public function testAccumulatesErrorsFromMultipleInvalidFields(): void
    {
        $customer = new CustomerParams();
        $customer->country = 'usa';
        $customer->zip = str_repeat('1', 11);
        $customer->email = 'invalid';

        $errors = $this->getErrors($customer);

        $this->assertArrayHasKey('country', $errors);
        $this->assertArrayHasKey('zip', $errors);
        $this->assertArrayHasKey('email', $errors);
    }
}
