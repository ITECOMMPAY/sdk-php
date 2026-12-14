<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

final class MaxLength implements RuleInterface
{
    private int $maxLength;

    public function __construct(int $maxLength)
    {
        $this->maxLength = $maxLength;
    }

    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            return sprintf('%s must be a string', $field);
        }

        if (mb_strlen($value, 'UTF-8') > $this->maxLength) {
            return sprintf('%s must not be longer than %d characters', $field, $this->maxLength);
        }

        return null;
    }
}
