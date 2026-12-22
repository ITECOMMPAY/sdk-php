<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Validation\Rule\Regex;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class RegexTest extends TestCase
{
    public function testReturnsNullWhenValueIsNull(): void
    {
        $rule = new Regex('/^[0-9]+$/');

        $result = $rule->validate('code', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenValueMatchesPattern(): void
    {
        $rule = new Regex('/^[0-9]+$/');

        $result = $rule->validate('code', '12345', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsDefaultErrorMessageWhenValueDoesNotMatchPattern(): void
    {
        $rule = new Regex('/^[0-9]+$/');

        $result = $rule->validate('code', 'abc123', new ValidationContext(new stdClass()));

        $this->assertSame('code has invalid format', $result);
    }

    /**
     * @dataProvider nonStringValueProvider
     */
    public function testReturnsErrorWhenValueIsNotString($value): void
    {
        $rule = new Regex('/^[0-9]+$/');

        $result = $rule->validate('code', $value, new ValidationContext(new stdClass()));

        $this->assertSame('code has invalid format', $result);
    }

    public function nonStringValueProvider(): array
    {
        return [
            'integer' => [123],
            'float' => [1.5],
            'boolean' => [true],
            'array' => [['123']],
            'object' => [new stdClass()],
        ];
    }

    public function testUsesCustomErrorMessageWhenProvided(): void
    {
        $rule = new Regex('/^[0-9]+$/', '%s must contain only digits');

        $result = $rule->validate('code', 'abc', new ValidationContext(new stdClass()));

        $this->assertSame('code must contain only digits', $result);
    }

    public function testThrowsWhenPatternIsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Pattern cannot be empty');

        new Regex('');
    }
}
