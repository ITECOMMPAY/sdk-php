<?php

declare(strict_types=1);

namespace Ecommpay\Validation;

interface RuleInterface
{
    /**
     * @param string $field
     * @param mixed $value
     * @param ValidationContext $context
     * @return string|null
     */
    public function validate(string $field, $value, ValidationContext $context): ?string;
}
