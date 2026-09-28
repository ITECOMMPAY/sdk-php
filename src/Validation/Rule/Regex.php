<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;
use Ecommpay\Exception\InvalidArgumentException;

final class Regex implements RuleInterface
{
    private string $pattern;
    private string $message;

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(string $pattern, string $message = '%s has invalid format')
    {
        if ($pattern === '') {
            throw new InvalidArgumentException('Pattern cannot be empty');
        }

        $this->pattern = $pattern;
        $this->message = $message;
    }

    /** @psalm-suppress InvalidFalsableReturnType */
    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if ($value === null) {
            return null;
        }

        /** @psalm-suppress FalsableReturnStatement */
        /** @psalm-suppress ArgumentTypeCoercion */
        if (!is_string($value) || !preg_match($this->pattern, $value)) {
            return sprintf($this->message, $field);
        }

        return null;
    }
}
