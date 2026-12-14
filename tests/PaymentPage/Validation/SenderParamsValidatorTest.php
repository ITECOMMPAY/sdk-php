<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\SenderParams;
use Ecommpay\PaymentPage\Validation\SenderParamsValidator;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class SenderParamsValidatorTest extends TestCase
{
    private SenderParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new SenderParamsValidator();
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
        $this->validator->validate(new SenderParams());

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider maxLengthFieldProvider
     */
    public function testThrowsWhenFieldExceedsMaxLength(string $field, int $maxLength): void
    {
        $dto = new SenderParams();
        $dto->{$field} = str_repeat('a', $maxLength + 1);

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey($field, $errors);
        $this->assertSame(
            [sprintf('%s must not be longer than %d characters', $field, $maxLength)],
            $errors[$field]
        );
    }

    public function maxLengthFieldProvider(): array
    {
        return [
            'address' => ['address', 99],
            'city' => ['city', 25],
            'descriptor' => ['descriptor', 25],
            'firstName' => ['firstName', 255],
            'lastName' => ['lastName', 255],
            'walletId' => ['walletId', 64],
            'zip' => ['zip', 255],
        ];
    }

    public function testThrowsWhenCountryIsInvalid(): void
    {
        $dto = new SenderParams();
        $dto->country = 'usa';

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('country', $errors);
    }

    public function testDoesNotThrowWhenCountryAndStateAreBothNull(): void
    {
        $dto = new SenderParams();
        $dto->country = null;
        $dto->state = null;

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenCountryIsSetAndStateIsMissing(): void
    {
        $dto = new SenderParams();
        $dto->country = 'US';
        $dto->state = null;

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('state', $errors);
        $this->assertSame(['state is required'], $errors['state']);
    }

    public function testDoesNotThrowWhenCountryIsSetAndStateIsValid(): void
    {
        $dto = new SenderParams();
        $dto->country = 'US';
        $dto->state = 'CA';

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function testThrowsWhenStateDoesNotMatchPatternRegardlessOfCountry(): void
    {
        $dto = new SenderParams();
        $dto->country = null;
        $dto->state = 'invalid-state-code';

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('state', $errors);
        $this->assertSame(
            ['state must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator'],
            $errors['state']
        );
    }

    public function testAccumulatesErrorsWhenCountryIsInvalidAndStateIsRequired(): void
    {
        $dto = new SenderParams();
        $dto->country = 'usa';
        $dto->state = null;

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('country', $errors);
        $this->assertArrayHasKey('state', $errors);
        $this->assertSame(['state is required'], $errors['state']);
    }
}
