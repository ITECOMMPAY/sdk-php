<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Validation\MerchantParamsValidator;
use Ecommpay\PaymentPage\Dto\MerchantParams;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class MerchantParamsValidatorTest extends TestCase
{
    private MerchantParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new MerchantParamsValidator();
    }

    private function getErrors(object $dto): array
    {
        try {
            $this->validator->validate($dto);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    public function testDoesNotThrowWhenAllFieldsAreNull(): void
    {
        $dto = new MerchantParams();

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenDescriptorExceedsMaxLength(): void
    {
        $dto = new MerchantParams();
        $dto->descriptor = str_repeat('a', 26);

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('descriptor', $errors);
        $this->assertSame(
            ['descriptor must not be longer than 25 characters'],
            $errors['descriptor']
        );
    }

    public function testAcceptsDescriptorAtExactlyMaxLength(): void
    {
        $dto = new MerchantParams();
        $dto->descriptor = str_repeat('a', 25);

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider enabledFieldProvider
     */
    public function testAcceptsAllowedEnabledChoiceValues(string $field): void
    {
        foreach ([0, 1, 2] as $value) {
            $dto = new MerchantParams();
            $dto->{$field} = $value;

            $this->validator->validate($dto);
        }

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider enabledFieldProvider
     */
    public function testThrowsWhenEnabledFieldIsNotInAllowedChoices(string $field): void
    {
        $dto = new MerchantParams();
        $dto->{$field} = 3;

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey($field, $errors);
        $this->assertSame(
            [sprintf('%s must be one of: 0, 1, 2', $field)],
            $errors[$field]
        );
    }

    public function enabledFieldProvider(): array
    {
        return [
            'failEnabled' => ['failEnabled'],
            'returnEnabled' => ['returnEnabled'],
            'successEnabled' => ['successEnabled'],
        ];
    }

    /**
     * @dataProvider redirectModeFieldProvider
     */
    public function testAcceptsValidRedirectModeValue(string $field): void
    {
        $dto = new MerchantParams();
        $dto->{$field} = MerchantParams::REDIRECT_MODES[0];

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider redirectModeFieldProvider
     */
    public function testThrowsWhenRedirectModeFieldIsInvalid(string $field): void
    {
        $dto = new MerchantParams();
        $dto->{$field} = 'completely_invalid_mode';

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey($field, $errors);
    }

    public function redirectModeFieldProvider(): array
    {
        return [
            'failRedirectMode' => ['failRedirectMode'],
            'returnRedirectMode' => ['returnRedirectMode'],
            'successRedirectMode' => ['successRedirectMode'],
        ];
    }

    public function testAccumulatesErrorsFromMultipleInvalidFields(): void
    {
        $dto = new MerchantParams();
        $dto->descriptor = str_repeat('a', 30);
        $dto->failEnabled = 5;

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('descriptor', $errors);
        $this->assertArrayHasKey('failEnabled', $errors);
    }
}
