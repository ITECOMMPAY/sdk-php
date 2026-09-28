<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

final class Min implements RuleInterface
{
    private int $min;

    public function __construct(int $min)
    {
        $this->min = $min;
    }

    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_int($value)) {
            return sprintf('%s must be an integer', $field);
        }

        if ($value < $this->min) {
            return sprintf('%s must be greater than or equal to %d', $field, $this->min);
        }

        return null;
    }
}
