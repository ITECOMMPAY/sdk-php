<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\Range;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class RangeTest extends TestCase
{
    public function testReturnsNullWhenValueIsNull(): void
    {
        $rule = new Range(1, 10);

        $result = $rule->validate('age', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    /**
     * @dataProvider nonIntegerValueProvider
     */
    public function testReturnsIntegerErrorWhenValueIsNotInteger($value): void
    {
        $rule = new Range(1, 10);

        $result = $rule->validate('age', $value, new ValidationContext(new stdClass()));

        $this->assertSame('age must be an integer', $result);
    }

    public function nonIntegerValueProvider(): array
    {
        return [
            'float' => [5.5],
            'float integer-like' => [5.0],
            'numeric string' => ['5'],
            'boolean true' => [true],
            'boolean false' => [false],
            'array' => [[5]],
            'object' => [new stdClass()],
        ];
    }

    public function testReturnsNullWhenValueEqualsMin(): void
    {
        $rule = new Range(1, 10);

        $result = $rule->validate('age', 1, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenValueEqualsMax(): void
    {
        $rule = new Range(1, 10);

        $result = $rule->validate('age', 10, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenValueIsWithinRange(): void
    {
        $rule = new Range(1, 10);

        $result = $rule->validate('age', 5, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsErrorWhenValueIsBelowMin(): void
    {
        $rule = new Range(1, 10);

        $result = $rule->validate('age', 0, new ValidationContext(new stdClass()));

        $this->assertSame('age must be between 1 and 10', $result);
    }

    public function testReturnsErrorWhenValueIsAboveMax(): void
    {
        $rule = new Range(1, 10);

        $result = $rule->validate('age', 11, new ValidationContext(new stdClass()));

        $this->assertSame('age must be between 1 and 10', $result);
    }

    public function testHandlesNegativeRange(): void
    {
        $rule = new Range(-10, -1);

        $this->assertNull($rule->validate('offset', -5, new ValidationContext(new stdClass())));

        $this->assertSame(
            'offset must be between -10 and -1',
            $rule->validate('offset', 0, new ValidationContext(new stdClass())),
        );
    }

    public function testHandlesSingleValueRangeWhenMinEqualsMax(): void
    {
        $rule = new Range(5, 5);

        $this->assertNull($rule->validate('value', 5, new ValidationContext(new stdClass())));

        $this->assertSame(
            'value must be between 5 and 5',
            $rule->validate('value', 4, new ValidationContext(new stdClass())),
        );
    }
}
