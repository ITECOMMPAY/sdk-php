<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\MaxLength;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class MaxLengthTest extends TestCase
{
    public function testReturnsNullWhenValueIsNull(): void
    {
        $rule = new MaxLength(10);

        $result = $rule->validate('name', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    /**
     * @dataProvider nonStringValueProvider
     */
    public function testReturnsStringErrorWhenValueIsNotString($value): void
    {
        $rule = new MaxLength(10);

        $result = $rule->validate('name', $value, new ValidationContext(new stdClass()));

        $this->assertSame('name must be a string', $result);
    }

    public function nonStringValueProvider(): array
    {
        return [
            'integer' => [12345],
            'float'   => [1.5],
            'boolean' => [true],
            'array'   => [['abc']],
            'object'  => [new stdClass()],
        ];
    }

    public function testReturnsNullWhenLengthIsLessThanMax(): void
    {
        $rule = new MaxLength(10);

        $result = $rule->validate('name', 'short', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenLengthEqualsMax(): void
    {
        $rule = new MaxLength(5);

        $result = $rule->validate('name', 'exact', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsErrorWhenLengthExceedsMax(): void
    {
        $rule = new MaxLength(5);

        $result = $rule->validate('name', 'too-long', new ValidationContext(new stdClass()));

        $this->assertSame('name must not be longer than 5 characters', $result);
    }

    public function testReturnsNullForEmptyString(): void
    {
        $rule = new MaxLength(5);

        $result = $rule->validate('name', '', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testCountsMultibyteCharactersCorrectly(): void
    {
        $rule = new MaxLength(5);

        $result = $rule->validate('name', 'Привет', new ValidationContext(new stdClass()));

        $this->assertSame('name must not be longer than 5 characters', $result);
    }

    public function testAllowsMultibyteStringWithinLimit(): void
    {
        $rule = new MaxLength(6);

        $result = $rule->validate('name', 'Привет', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }
}
