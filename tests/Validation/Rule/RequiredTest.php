<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\Required;
use PHPUnit\Framework\TestCase;
use stdClass;

class RequiredTest extends TestCase
{
    private Required $rule;

    protected function setUp(): void
    {
        $this->rule = new Required();
    }

    public function testReturnsErrorMessageWhenValueIsNull(): void
    {
        $result = $this->rule->validate('amount', null, new stdClass());

        $this->assertSame('amount is required', $result);
    }

    public function testReturnsErrorMessageWhenValueIsEmptyString(): void
    {
        $result = $this->rule->validate('currency', '', new stdClass());

        $this->assertSame('currency is required', $result);
    }

    public function testReturnsNullWhenValueIsNonEmptyString(): void
    {
        $result = $this->rule->validate('name', 'Alex', new stdClass());

        $this->assertNull($result);
    }

    /**
     * @dataProvider validValueProvider
     */
    public function testReturnsNullForValidValues($value): void
    {
        $result = $this->rule->validate('field', $value, new stdClass());

        $this->assertNull($result);
    }

    public function validValueProvider(): array
    {
        return [
            'zero integer' => [0],
            'zero float' => [0.0],
            'false boolean' => [false],
            'whitespace string' => [' '],
            'empty array' => [[]],
            'string "0"' => ['0'],
            'positive number' => [100],
            'object value' => [new stdClass()],
        ];
    }
}
