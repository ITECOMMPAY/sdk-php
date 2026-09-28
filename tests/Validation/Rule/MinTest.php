<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\Min;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class MinTest extends TestCase
{
    public function testReturnsNullWhenValueIsNull(): void
    {
        $rule = new Min(10);

        $result = $rule->validate('amount', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenValueEqualsMin(): void
    {
        $rule = new Min(10);

        $result = $rule->validate('amount', 10, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullWhenValueIsGreaterThanMin(): void
    {
        $rule = new Min(10);

        $result = $rule->validate('amount', 15, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsErrorMessageWhenValueIsLessThanMin(): void
    {
        $rule = new Min(10);

        $result = $rule->validate('amount', 5, new ValidationContext(new stdClass()));

        $this->assertSame('amount must be greater than or equal to 10', $result);
    }

    public function testHandlesNegativeMinValue(): void
    {
        $rule = new Min(-5);

        $this->assertNull($rule->validate('offset', -5, new ValidationContext(new stdClass())));
        $this->assertNull($rule->validate('offset', 0, new ValidationContext(new stdClass())));
        $this->assertSame(
            'offset must be greater than or equal to -5',
            $rule->validate('offset', -10, new ValidationContext(new stdClass())),
        );
    }

    public function testHandlesZeroMinValue(): void
    {
        $rule = new Min(0);

        $this->assertNull($rule->validate('count', 0, new ValidationContext(new stdClass())));
        $this->assertSame(
            'count must be greater than or equal to 0',
            $rule->validate('count', -1, new ValidationContext(new stdClass())),
        );
    }

    /**
     * @dataProvider nonIntegerValueProvider
     */
    public function testReturnsIntegerErrorMessageWhenValueIsNotInteger($value): void
    {
        $rule = new Min(10);

        $result = $rule->validate('amount', $value, new ValidationContext(new stdClass()));

        $this->assertSame('amount must be an integer', $result);
    }

    public function nonIntegerValueProvider(): array
    {
        return [
            'float value' => [10.5],
            'float equal to min' => [10.0],
            'numeric string' => ['15'],
            'non-numeric string' => ['abc'],
            'boolean true' => [true],
            'boolean false' => [false],
            'array value' => [[10]],
            'object value' => [new stdClass()],
        ];
    }
}
