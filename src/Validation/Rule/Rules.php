<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;

/**
 * Groups multiple validation rules and applies them sequentially
 */
class Rules implements RuleInterface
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

    public function validate(string $field, $value, object $dto): ?string
    {
        foreach ($this->rules as $rule) {
            $error = $rule->validate($field, $value, $dto);
            if ($error !== null) {
                return $error;
            }
        }
        return null;
    }
}
