<?php

declare(strict_types=1);

namespace Ecommpay\Validation\Rule;

use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Exception\ValidationException;
use Ecommpay\Validation\ValidationContext;

/**
 * Validates a nested DTO using the specified validator
 */
final class Nested
{
    private AbstractValidator $validator;
    private bool $required;

    public function __construct(AbstractValidator $validator, bool $required = false)
    {
        $this->validator = $validator;
        $this->required = $required;
    }

    /**
     * @throws ValidationException
     */
    public function validate(?object $dto, string $field, object $parent): void
    {
        if ($dto === null) {
            if ($this->required) {
                throw new ValidationException([
                    $field => [
                        sprintf('%s is required', $field),
                    ],
                ]);
            }
            return;
        }

        $this->validator->validate($dto, $field, new ValidationContext($dto, $parent));
    }
}
