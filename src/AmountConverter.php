<?php

declare(strict_types=1);

namespace Ecommpay;

use Ecommpay\Exception\UnsupportedCurrencyException;

final class AmountConverter
{
    private const EXPONENTS_PATH = __DIR__ . '/../resources/currency-exponents.php';

    /**
     * @var array<string, int>
     */
    private array $exponents;

    public function __construct()
    {
        /** @psalm-suppress UnresolvableInclude */
        $this->exponents = require self::EXPONENTS_PATH;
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
