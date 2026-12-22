<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\CountryCode;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class CountryCodeTest extends TestCase
{
    private CountryCode $rule;

    protected function setUp(): void
    {
        $this->rule = new CountryCode();
    }

    public function testReturnsNullWhenValueIsNull(): void
    {
        $result = $this->rule->validate('country', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsErrorWhenValueIsNotString(): void
    {
        $result = $this->rule->validate('country', [], new ValidationContext(new stdClass()));
        $this->assertSame('country must be a string', $result);
    }

    /**
     * @dataProvider validCountryCodeProvider
     */
    public function testReturnsNullForValidCountryCode(string $code): void
    {
        $result = $this->rule->validate('country', $code, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function validCountryCodeProvider(): array
    {
        return [
            ['US'],
            ['RU'],
            ['GB'],
            ['DE'],
        ];
    }

    /**
     * @dataProvider invalidCountryCodeFormatProvider
     */
    public function testReturnsFormatErrorForInvalidCountryCode(string $code): void
    {
        $result = $this->rule->validate('country', $code, new ValidationContext(new stdClass()));

        $this->assertSame(
            'country must be a valid ISO 3166-1 alpha-2 country code',
            $result,
        );
    }

    public function invalidCountryCodeFormatProvider(): array
    {
        return [
            'lowercase' => ['us'],
            'mixed case' => ['Us'],
            'single letter' => ['U'],
            'three letters' => ['USA'],
            'empty string' => [''],
            'digits' => ['12'],
            'letter and digit' => ['U1'],
            'with whitespace' => [' US'],
            'with trailing space' => ['US '],
        ];
    }
}
