<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests;

use Ecommpay\AmountConverter;
use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\UnsupportedCurrencyException;
use PHPUnit\Framework\TestCase;

class AmountConverterTest extends TestCase
{
    private const FIXTURE_PATH = __DIR__ . '/Fixtures/currency-exponents.php';

    private function createConverter(): AmountConverter
    {
        return new AmountConverter(self::FIXTURE_PATH);
    }

    public function testConstructorThrowsExceptionWhenFileDoesNotExist(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/does not exist/');

        new AmountConverter('/non/existent/path.php');
    }

    public function testToMinor(): void
    {
        $converter = $this->createConverter();

        $this->assertSame(10050, $converter->toMinor(100.50, 'USD'));
    }

    public function testToMinorWithZeroExponent(): void
    {
        $converter = $this->createConverter();

        $this->assertSame(1500, $converter->toMinor(1500, 'JPY'));
    }

    public function testToMinorWithThreeDecimalExponent(): void
    {
        $converter = $this->createConverter();

        $this->assertSame(1000500, $converter->toMinor(1000.5, 'BHD'));
    }

    public function testToMinorRoundsFractionalMinorUnits(): void
    {
        $converter = $this->createConverter();

        // 19.999 * 100 = 1999.9 -> round to 2000
        $this->assertSame(2000, $converter->toMinor(19.999, 'USD'));

        // 19.99 * 100 = 1999
        $this->assertSame(1999, $converter->toMinor(19.99, 'USD'));
    }

    public function testToMinorThrowsExceptionForUnknownCurrency(): void
    {
        $converter = $this->createConverter();

        $this->expectException(UnsupportedCurrencyException::class);
        $converter->toMinor(100, 'XYZ');
    }

    public function testToMinorThrowsExceptionWhenExponentIsNotInteger(): void
    {
        $converter = $this->createConverter();

        $this->expectException(UnsupportedCurrencyException::class);
        $converter->toMinor(100, 'BAD');
    }

    public function testToMajorConvertsAmountUsingExponent(): void
    {
        $converter = $this->createConverter();

        $this->assertSame(100.5, $converter->toMajor(10050, 'USD'));
    }

    public function testToMajorWithZeroExponent(): void
    {
        $converter = $this->createConverter();

        $this->assertSame(1500.0, $converter->toMajor(1500, 'JPY'));
    }

    public function testToMajorWithThreeDecimalExponent(): void
    {
        $converter = $this->createConverter();

        $this->assertSame(1000.5, $converter->toMajor(1000500, 'BHD'));
    }

    public function testToMajorThrowsExceptionForUnknownCurrency(): void
    {
        $converter = $this->createConverter();

        $this->expectException(UnsupportedCurrencyException::class);
        $converter->toMajor(100, 'XYZ');
    }

    public function testToMajorThrowsExceptionWhenExponentIsNotInteger(): void
    {
        $converter = $this->createConverter();

        $this->expectException(UnsupportedCurrencyException::class);
        $converter->toMajor(100, 'BAD');
    }
}
