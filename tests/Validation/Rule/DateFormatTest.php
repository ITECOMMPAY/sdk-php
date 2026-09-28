<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\DateFormat;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class DateFormatTest extends TestCase
{
    public function testReturnsNullWhenValueIsNull(): void
    {
        $rule = new DateFormat('Y-m-d');

        $result = $rule->validate('birth_date', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    /**
     * @dataProvider nonStringValueProvider
     */
    public function testReturnsStringErrorWhenValueIsNotString($value): void
    {
        $rule = new DateFormat('Y-m-d');

        $result = $rule->validate('birth_date', $value, new ValidationContext(new stdClass()));

        $this->assertSame('birth_date must be a string', $result);
    }

    public function nonStringValueProvider(): array
    {
        return [
            'integer' => [20230615],
            'float' => [2023.06],
            'boolean' => [true],
            'array' => [['2023-06-15']],
            'object' => [new stdClass()],
        ];
    }

    public function testReturnsNullForValidDateMatchingFormat(): void
    {
        $rule = new DateFormat('Y-m-d');

        $result = $rule->validate('birth_date', '2023-06-15', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsNullForValidDateTimeMatchingFormat(): void
    {
        $rule = new DateFormat('Y-m-d H:i:s');

        $result = $rule->validate('created_at', '2023-06-15 14:30:00', new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function testReturnsErrorWhenValueDoesNotMatchFormatAtAll(): void
    {
        $rule = new DateFormat('Y-m-d');

        $result = $rule->validate('birth_date', 'not-a-date', new ValidationContext(new stdClass()));

        $this->assertSame('birth_date must match format Y-m-d', $result);
    }

    public function testReturnsErrorWhenValueUsesWrongDelimiter(): void
    {
        $rule = new DateFormat('Y-m-d');

        $result = $rule->validate('birth_date', '2023/06/15', new ValidationContext(new stdClass()));

        $this->assertSame('birth_date must match format Y-m-d', $result);
    }

    public function testReturnsErrorForOverflowingDateComponents(): void
    {
        $rule = new DateFormat('Y-m-d');

        // DateTime::createFromFormat can roll the 32nd day into the next month,
        // but formatting it back will not match the original string
        $result = $rule->validate('birth_date', '2023-06-32', new ValidationContext(new stdClass()));

        $this->assertSame('birth_date must match format Y-m-d', $result);
    }

    public function testReturnsErrorWhenDigitsAreMissingLeadingZero(): void
    {
        $rule = new DateFormat('Y-m-d');

        // createFromFormat can parse '2023-6-15', but formatting it back will produce '2023-06-15',
        // which will not match the original string
        $result = $rule->validate('birth_date', '2023-6-15', new ValidationContext(new stdClass()));

        $this->assertSame('birth_date must match format Y-m-d', $result);
    }

    public function testReturnsErrorWhenValueHasExtraCharacters(): void
    {
        $rule = new DateFormat('Y-m-d');

        $result = $rule->validate('birth_date', '2023-06-15extra', new ValidationContext(new stdClass()));

        $this->assertSame('birth_date must match format Y-m-d', $result);
    }
}
