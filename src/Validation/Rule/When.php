<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

/**
 * Applies a validation rule only when the given condition is satisfied
 */
final class When implements RuleInterface
{
    /**
     * @var callable
     */
    private $condition;

    private RuleInterface $rule;

    public function __construct(callable $condition, RuleInterface $rule)
    {
        $this->condition = $condition;
        $this->rule = $rule;
    }

    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        if (!(($this->condition)($context))) {
            return null;
        }

        return $this->rule->validate($field, $value, $context);
    }
}
