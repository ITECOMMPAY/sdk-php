<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

final class Range implements RuleInterface
{
    private int $min;
    private int $max;

    public function __construct(int $min, int $max)
    {
        $this->min = $min;
        $this->max = $max;
    }

    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_int($value)) {
            return sprintf('%s must be an integer', $field);
        }

        if ($value < $this->min || $value > $this->max) {
            return sprintf('%s must be between %d and %d', $field, $this->min, $this->max);
        }

        return null;
    }
}
