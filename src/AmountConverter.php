<?php

declare(strict_types=1);

namespace Ecommpay;

use Ecommpay\Exception\UnsupportedCurrencyException;
use Ecommpay\Exception\InvalidArgumentException;

class AmountConverter
{
    private const DEFAULT_EXPONENTS_PATH = __DIR__ . '/../resources/currency-exponents.php';

    /**
     * @var array<string, int>
     */
    private array $exponents;

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(?string $exponentsPath = null)
    {
        $exponentsPath = $exponentsPath ?? self::DEFAULT_EXPONENTS_PATH;

        if (!is_file($exponentsPath)) {
            throw new InvalidArgumentException(sprintf('Currency exponents file "%s" does not exist', $exponentsPath));
        }

        $exponents = require $exponentsPath;

        if (!is_array($exponents)) {
            throw new InvalidArgumentException(
                sprintf('Currency exponents file "%s" must return an array', $exponentsPath),
            );
        }

        $this->exponents = $exponents;
    }

    /**
     * @throws UnsupportedCurrencyException
     */
    public function toMinor(float $amount, string $currency): int
    {
        $exponent = $this->getExponent($currency);
        return (int)round($amount * (float)(10 ** $exponent));
    }

    /**
     * @throws UnsupportedCurrencyException
     */
    public function toMajor(int $amount, string $currency): float
    {
        $exponent = $this->getExponent($currency);
        return round($amount / (10 ** $exponent), $exponent);
    }

    /**
     * @throws UnsupportedCurrencyException
     */
    private function getExponent(string $currency): int
    {
        $exponent = $this->exponents[$currency] ?? null;
        if (!is_int($exponent)) {
            throw new UnsupportedCurrencyException("Currency $currency misconfigured: exponent missing or invalid");
        }
        return $exponent;
    }
}
