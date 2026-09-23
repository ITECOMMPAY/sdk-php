<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\RuleInterface;

class Required implements RuleInterface
{
    public function validate(string $field, $value, object $dto): ?string
    {
        if ($value === null || $value === '') {
            return sprintf('%s is required', $field);
        }
        return null;
    }
}
