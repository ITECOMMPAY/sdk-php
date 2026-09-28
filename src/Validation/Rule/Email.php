<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

final class Email implements RuleInterface
{
    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            return sprintf('%s must be a valid email', $field);
        }

        return null;
    }
}
