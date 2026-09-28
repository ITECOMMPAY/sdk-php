<?php

declare(strict_types=1);

namespace Ecommpay\Exception;

final class ValidationException extends EcommpayException
{
    private array $errors;

    public function __construct(array $errors)
    {
        parent::__construct('Validation failed');
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
