<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Validation\BillingParamsValidator;
use Ecommpay\PaymentPage\Dto\BillingParams;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class BillingParamsValidatorTest extends TestCase
{
    private BillingParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new BillingParamsValidator();
    }

    private function getErrors(BillingParams $billing): array
    {
        try {
            $this->validator->validate($billing);
            $this->fail('Expected ValidationException was not thrown');
        } catch (ValidationException $e) {
            return $e->getErrors();
        }
    }

    public function testDoesNotThrowWhenCountryIsNull(): void
    {
        $billing = new BillingParams();

        $this->validator->validate($billing);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenCountryIsInvalidFormat(): void
    {
        $billing = new BillingParams(null, 'usa');

        $errors = $this->getErrors($billing);

        $this->assertArrayHasKey('country', $errors);
        $this->assertSame(
            ['country must be a valid ISO 3166-1 alpha-2 country code'],
            $errors['country']
        );
    }

    public function testDoesNotThrowWhenCountryAndRegionCodeAreBothNull(): void
    {
        $billing = new BillingParams();

        $this->validator->validate($billing);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenCountryIsSetAndRegionCodeIsMissing(): void
    {
        $billing = new BillingParams(null, 'US', null, null);

        $errors = $this->getErrors($billing);

        $this->assertArrayHasKey('regionCode', $errors);
        $this->assertSame(['regionCode is required'], $errors['regionCode']);
    }

    public function testDoesNotThrowWhenCountryIsSetAndRegionCodeIsValid(): void
    {
        $billing = new BillingParams(null, 'US', null, 'CA');

        $this->validator->validate($billing);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenRegionCodeDoesNotMatchPatternAndCountryIsSet(): void
    {
        $billing = new BillingParams(null, 'US', null, 'invalid-code');

        $errors = $this->getErrors($billing);

        $this->assertArrayHasKey('regionCode', $errors);
        $this->assertSame(
            ['regionCode must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator'],
            $errors['regionCode']
        );
    }

    public function testRegionCodeFormatIsValidatedEvenWhenCountryIsNull(): void
    {
        $billing = new BillingParams(null, null, null, 'invalid-code-too-long');

        $errors = $this->getErrors($billing);

        $this->assertArrayHasKey('regionCode', $errors);
        $this->assertSame(
            ['regionCode must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator'],
            $errors['regionCode']
        );
    }

    /**
     * @dataProvider validRegionCodeProvider
     */
    public function testAcceptsVariousValidRegionCodeFormats(string $regionCode): void
    {
        $billing = new BillingParams(null, 'US', null, $regionCode);

        $this->validator->validate($billing);

        $this->addToAssertionCount(1);
    }

    public function validRegionCodeProvider(): array
    {
        return [
            'single letter' => ['A'],
            'two letters' => ['CA'],
            'three letters' => ['ABC'],
            'single digit' => ['1'],
            'alphanumeric mix' => ['A1B'],
        ];
    }

    /**
     * @dataProvider invalidRegionCodeFormatProvider
     */
    public function testRejectsVariousInvalidRegionCodeFormats(string $regionCode): void
    {
        $billing = new BillingParams(null, 'US', null, $regionCode);

        $errors = $this->getErrors($billing);

        $this->assertArrayHasKey('regionCode', $errors);
    }

    public function invalidRegionCodeFormatProvider(): array
    {
        return [
            'four characters' => ['ABCD'],
            'lowercase letters' => ['ca'],
            'contains hyphen' => ['A-B'],
            'empty string' => [''],
        ];
    }
}
