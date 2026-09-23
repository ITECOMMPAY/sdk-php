<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;

class Choice implements RuleInterface
{
    private array $choices;

    public function __construct(array $choices)
    {
        $this->choices = $choices;
    }

    public function validate(string $field, $value, object $dto): ?string
    {
        if ($value !== null && !in_array($value, $this->choices, true)) {
            return sprintf('%s must be one of: %s', $field, implode(', ', $this->choices));
        }
        return null;
    }
}
