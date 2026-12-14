<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;
use Ecommpay\Validation\ValidationContext;

/**
 * Groups multiple validation rules and applies them sequentially
 */
final class Rules implements RuleInterface
{
    /**
     * @var RuleInterface[]
     */
    private array $rules;

    /**
     * @param RuleInterface[] $rules
     */
    public function __construct(array $rules)
    {
        $this->rules = $rules;
    }

    public function validate(string $field, $value, ValidationContext $context): ?string
    {
        foreach ($this->rules as $rule) {
            $error = $rule->validate($field, $value, $context);
            if ($error !== null) {
                return $error;
            }
        }
        return null;
    }
}
