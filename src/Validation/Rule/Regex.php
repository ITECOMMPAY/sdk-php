<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

final class Regex implements RuleInterface
{
    private string $pattern;
    private string $message;

    public function __construct(string $pattern, string $message = '%s has invalid format')
    {
        $this->pattern = $pattern;
        $this->message = $message;
    }

    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value !== null && (!is_string($value) || !preg_match($this->pattern, $value))) {
            /** @psalm-suppress FalsableReturnStatement */
            return sprintf($this->message, $field);
        }
        return null;
    }
}
