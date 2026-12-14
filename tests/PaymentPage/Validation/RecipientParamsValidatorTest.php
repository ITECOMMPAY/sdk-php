<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\RecipientParams;
use Ecommpay\PaymentPage\Validation\RecipientParamsValidator;
use Ecommpay\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class RecipientParamsValidatorTest extends TestCase
{
    private RecipientParamsValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new RecipientParamsValidator();
    }

    private function createValidDto(): RecipientParams
    {
        $dto = new RecipientParams();
        $dto->address = 'Some address';
        $dto->cardHolder = 'John Doe';
        $dto->city = 'Los Angeles';
        $dto->country = 'US';
        $dto->dayOfBirth = '15-06-1990';
        $dto->firstName = 'John';
        $dto->lastName = 'Doe';
        $dto->pan = '4111111111111111';
        $dto->state = 'CA';
        $dto->stateCode = 'CA';
        $dto->walletId = 'wallet-1';
        $dto->walletOwner = 'John Doe';

        return $dto;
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

    public function testDoesNotThrowForFullyValidDto(): void
    {
        $this->validator->validate($this->createValidDto());

        $this->addToAssertionCount(1);
    }

    public function testDoesNotThrowWhenAllFieldsAreNull(): void
    {
        $this->validator->validate(new RecipientParams());

        $this->addToAssertionCount(1);
    }

    /**
     * @dataProvider maxLengthFieldProvider
     */
    public function testThrowsWhenFieldExceedsMaxLength(string $field, int $maxLength): void
    {
        $dto = $this->createValidDto();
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
            'cardHolder' => ['cardHolder', 255],
            'city' => ['city', 25],
            'firstName' => ['firstName', 255],
            'lastName' => ['lastName', 255],
            'walletId' => ['walletId', 64],
            'walletOwner' => ['walletOwner', 255],
        ];
    }

    public function testThrowsWhenCountryIsInvalid(): void
    {
        $dto = $this->createValidDto();
        $dto->country = 'usa';

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('country', $errors);
    }

    public function testThrowsWhenDayOfBirthDoesNotMatchFormat(): void
    {
        $dto = $this->createValidDto();
        $dto->dayOfBirth = '1990-06-15';

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('dayOfBirth', $errors);
        $this->assertSame(['dayOfBirth must match format d-m-Y'], $errors['dayOfBirth']);
    }

    /**
     * @dataProvider invalidPanProvider
     */
    public function testThrowsWhenPanIsInvalid(string $pan): void
    {
        $dto = $this->createValidDto();
        $dto->pan = $pan;

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('pan', $errors);
        $this->assertSame(
            ['pan must be specified as is, without masked characters, spaces, or other separators and be between 15 and 19 characters long'],
            $errors['pan']
        );
    }

    public function invalidPanProvider(): array
    {
        return [
            'too short' => ['12345'],
            'too long' => ['12345678901234567890'],
            'contains spaces' => ['4111 1111 1111 1111'],
            'contains mask' => ['411111******1111'],
            'contains letters' => ['411111111111111a'],
        ];
    }

    /**
     * @dataProvider validPanLengthProvider
     */
    public function testAcceptsPanAtBoundaryLengths(string $pan): void
    {
        $dto = $this->createValidDto();
        $dto->pan = $pan;

        $this->validator->validate($dto);

        $this->addToAssertionCount(1);
    }

    public function validPanLengthProvider(): array
    {
        return [
            '15 digits' => ['123456789012345'],
            '19 digits' => ['1234567890123456789'],
        ];
    }

    /**
     * @dataProvider isoCodeFieldProvider
     */
    public function testThrowsWhenIsoCodeFieldDoesNotMatchPattern(string $field): void
    {
        $dto = $this->createValidDto();
        $dto->{$field} = 'invalid-code';

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey($field, $errors);
        $this->assertSame(
            [
                sprintf(
                    '%s must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator',
                    $field
                )
            ],
            $errors[$field]
        );
    }

    public function isoCodeFieldProvider(): array
    {
        return [
            'state' => ['state'],
            'stateCode' => ['stateCode'],
        ];
    }

    public function testAccumulatesErrorsFromMultipleInvalidFields(): void
    {
        $dto = $this->createValidDto();
        $dto->country = 'usa';
        $dto->pan = 'short';
        $dto->city = str_repeat('a', 30);

        $errors = $this->getErrors($dto);

        $this->assertArrayHasKey('country', $errors);
        $this->assertArrayHasKey('pan', $errors);
        $this->assertArrayHasKey('city', $errors);
    }
}
