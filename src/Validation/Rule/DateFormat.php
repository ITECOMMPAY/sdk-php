<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use DateTime;
use Ecommpay\Validation\ValidationContext;

final class DateFormat implements RuleInterface
{
    private string $format;

    public function __construct(string $format)
    {
        $this->format = $format;
    }

    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            return sprintf('%s must be a string', $field);
        }

        $date = DateTime::createFromFormat($this->format, $value);

        if ($date === false || $date->format($this->format) !== $value) {
            return sprintf('%s must match format %s', $field, $this->format);
        }

        return null;
    }
}
