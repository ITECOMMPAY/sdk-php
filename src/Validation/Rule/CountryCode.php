<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

final class CountryCode implements RuleInterface
{
    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            return sprintf('%s must be a string', $field);
        }

        if (!preg_match('/^[A-Z]{2}$/', $value)) {
            return sprintf('%s must be a valid ISO 3166-1 alpha-2 country code', $field);
        }

        return null;
    }
}
