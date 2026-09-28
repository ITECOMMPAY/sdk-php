<?php

declare(strict_types=1);

namespace Tests\Validation\Rule;

use Ecommpay\Validation\Rule\Email;
use Ecommpay\Validation\ValidationContext;
use PHPUnit\Framework\TestCase;
use stdClass;

class EmailTest extends TestCase
{
    private Email $rule;

    protected function setUp(): void
    {
        $this->rule = new Email();
    }

    public function testReturnsNullWhenValueIsNull(): void
    {
        $result = $this->rule->validate('email', null, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    /**
     * @dataProvider validEmailProvider
     */
    public function testReturnsNullForValidEmail(string $email): void
    {
        $result = $this->rule->validate('email', $email, new ValidationContext(new stdClass()));

        $this->assertNull($result);
    }

    public function validEmailProvider(): array
    {
        return [
            'simple' => ['user@example.com'],
            'with subdomain' => ['user@mail.example.com'],
            'with plus' => ['user+tag@example.com'],
            'with dots' => ['first.last@example.com'],
            'with digits' => ['user123@example123.com'],
        ];
    }

    /**
     * @dataProvider invalidEmailStringProvider
     */
    public function testReturnsErrorForInvalidEmailString(string $email): void
    {
        $result = $this->rule->validate('email', $email, new ValidationContext(new stdClass()));

        $this->assertSame('email must be a valid email', $result);
    }

    public function invalidEmailStringProvider(): array
    {
        return [
            'missing at' => ['userexample.com'],
            'missing domain' => ['user@'],
            'missing local' => ['@example.com'],
            'double at' => ['user@@example.com'],
            'empty string' => [''],
            'with spaces' => ['user @example.com'],
            'no tld' => ['user@example'],
        ];
    }

    /**
     * @dataProvider nonStringValueProvider
     */
    public function testReturnsErrorWhenValueIsNotString($value): void
    {
        $result = $this->rule->validate('email', $value, new ValidationContext(new stdClass()));

        $this->assertSame('email must be a valid email', $result);
    }

    public function nonStringValueProvider(): array
    {
        return [
            'integer' => [123],
            'boolean' => [true],
            'array' => [['user@example.com']],
            'object' => [new stdClass()],
        ];
    }
}
