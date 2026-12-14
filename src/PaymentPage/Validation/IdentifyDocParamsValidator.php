<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\CountryCode;

final class IdentifyDocParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'issueCountry' => new CountryCode(),
        ];
    }
}
