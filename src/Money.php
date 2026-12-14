<?php

declare(strict_types=1);

namespace Ecommpay;

use Ecommpay\Exception\UnsupportedCurrencyException;
use Ecommpay\Exception\InvalidArgumentException;

final class Money
{
    private int $minorAmount;
    private string $currency;

    /**
     * @throws InvalidArgumentException
     */
    private function __construct(int $minorAmount, string $currency)
    {
        if ($minorAmount < 0) {
            throw new InvalidArgumentException('Amount cannot be negative');
        }

        if (!preg_match('/^[A-Z]{3}$/', $currency)) {
            throw new InvalidArgumentException('Currency must be a 3-letter ISO code');
        }

        $this->minorAmount = $minorAmount;
        $this->currency = $currency;
    }

    /**
     * @throws InvalidArgumentException
     */
    public static function fromMinor(int $amount, string $currency): self
    {
        return new self($amount, strtoupper($currency));
    }

    /**
     * @throws InvalidArgumentException
     * @throws UnsupportedCurrencyException
     */
    public static function fromMajor(float $amount, string $currency): self
    {
        $currency = strtoupper($currency);

        return new self(
            (new AmountConverter())->toMinor($amount, $currency),
            $currency
        );
    }

    public function getMinorAmount(): int
    {
        return $this->minorAmount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }
}
