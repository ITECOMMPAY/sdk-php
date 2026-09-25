<?php

/** @noinspection PhpUnhandledExceptionInspection */
declare(strict_types=1);

namespace Tests;

use Ecommpay\Money;
use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\UnsupportedCurrencyException;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class MoneyTest extends TestCase
{
    public function testConstructorIsPrivate(): void
    {
        $reflection = new ReflectionClass(Money::class);
        $constructor = $reflection->getConstructor();

        $this->assertNotNull($constructor);
        $this->assertTrue($constructor->isPrivate());
    }

    public function testFromMinorCreatesInstanceWithGivenAmount(): void
    {
        $money = Money::fromMinor(10050, 'USD');

        $this->assertSame(10050, $money->getMinorAmount());
        $this->assertSame('USD', $money->getCurrency());
    }

    public function testFromMinorAcceptsZeroAmount(): void
    {
        $money = Money::fromMinor(0, 'USD');

        $this->assertSame(0, $money->getMinorAmount());
    }

    public function testFromMinorWithNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::fromMinor(-500, 'USD');
    }

    public function testFromMinorWithMixedCaseCurrency(): void
    {
        $money = Money::fromMinor(1000, 'UsD');

        $this->assertSame(1000, $money->getMinorAmount());
        $this->assertSame('USD', $money->getCurrency());
    }

    /**
     * @dataProvider invalidCurrencyFormatProvider
     */
    public function testFromMinorThrowsInvalidArgumentExceptionForInvalidCurrencyFormat(string $currency): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Currency must be a 3-letter ISO code');

        Money::fromMinor(1000, $currency);
    }

    public function invalidCurrencyFormatProvider(): array
    {
        return [
            'two letters' => ['US'],
            'four letters' => ['USDT'],
            'empty string' => [''],
            'contains digit' => ['US1'],
            'contains symbol' => ['US$'],
            'contains whitespace' => ['US '],
            'numeric string' => ['123'],
        ];
    }

    public function testFromMajorConvertsAmountUsingDefaultExponentsFile(): void
    {
        $money = Money::fromMajor(100.50, 'USD');

        $this->assertSame(10050, $money->getMinorAmount());
        $this->assertSame('USD', $money->getCurrency());
    }

    public function testFromMajorThrowsUnsupportedCurrencyExceptionForUnknownCurrency(): void
    {
        $this->expectException(UnsupportedCurrencyException::class);
        Money::fromMajor(100.0, 'ZZZ');
    }

    public function testGettersReturnValuesPassedToFromMinor(): void
    {
        $money = Money::fromMinor(2500, 'GBP');

        $this->assertSame(2500, $money->getMinorAmount());
        $this->assertSame('GBP', $money->getCurrency());
    }
}
