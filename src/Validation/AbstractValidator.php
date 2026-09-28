<?php

declare(strict_types=1);

namespace Ecommpay\Validation;

use Ecommpay\Exception\ValidationException;
use Ecommpay\Validation\Rule\Nested;

abstract class AbstractValidator
{
    /**
     * @return array
     */
    abstract protected function rules(): array;

    /**
     * @throws ValidationException
     */
    public function validate(object $dto, string $prefix = '', ?ValidationContext $context = null): void
    {
        $errors = [];

        foreach ($this->rules() as $field => $rule) {
            $value = $dto->$field ?? null;
            $path = $prefix !== '' ? $prefix . '.' . $field : $field;

            if ($rule instanceof Nested) {
                try {
                    $rule->validate($value, $path, $dto);
                } catch (ValidationException $exception) {
                    $errors = array_merge($errors, $exception->getErrors());
                }
                continue;
            }

            $error = $rule->validate($field, $value, $context ?? new ValidationContext($dto));

            if ($error !== null) {
                $errors[$path][] = $error;
            }
        }

        if ($errors) {
            throw new ValidationException($errors);
        }
    }
}
