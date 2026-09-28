<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\CurrencyCode;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class CurrencyCodeTest extends TestCase
{
    private CurrencyCode $rule;

    protected function setUp(): void
    {
        $this->rule = new CurrencyCode();
    }

    public function testReturnsNullWhenValueIsNull(): void
    {
        $result = $this->rule->validate('currency', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    /**
     * @dataProvider validCurrencyCodeProvider
     */
    public function testReturnsNullForValidCurrencyCode(string $code): void
    {
        $result = $this->rule->validate('currency', $code, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function validCurrencyCodeProvider(): array
    {
        return [
            ['USD'],
            ['RUB'],
            ['EUR'],
            ['GBP'],
        ];
    }

    /**
     * @dataProvider invalidCurrencyCodeFormatProvider
     */
    public function testReturnsFormatErrorForInvalidCurrencyCode(string $code): void
    {
        $result = $this->rule->validate('currency', $code, new ValidationContext(new stdClass()));

        $this->assertSame(
            'currency must be a valid ISO 4217 currency code',
            $result,
        );
    }

    public function invalidCurrencyCodeFormatProvider(): array
    {
        return [
            'lowercase' => ['usd'],
            'mixed case' => ['Usd'],
            'two letters' => ['US'],
            'four letters' => ['USDT'],
            'empty string' => [''],
            'digits' => ['123'],
            'letters and digit' => ['US1'],
            'with whitespace' => [' USD'],
            'with trailing space' => ['USD '],
        ];
    }
}
