<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;

/**
 * Applies a validation rule only when the given condition is satisfied
 */
class When implements RuleInterface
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

    public function validate(string $field, $value, object $dto): ?string
    {
        if (!(($this->condition)($dto))) {
            return null;
        }

        return $this->rule->validate($field, $value, $dto);
    }
}
