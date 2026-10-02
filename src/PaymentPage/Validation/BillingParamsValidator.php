<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\CountryCode;
use Ecommpay\Validation\Rule\Regex;
use Ecommpay\Validation\Rule\Required;
use Ecommpay\Validation\Rule\Rules;
use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\ValidationContext;

final class BillingParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'country' => new CountryCode(),
            'regionCode' => new Rules([
                new When(
                    fn (ValidationContext $context) => $context->getCurrent()->country !== null,
                    new Required(),
                ),
                new Regex(
                    '/^[A-Z0-9]{1,3}$/',
                    '%s must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator'
                ),
            ]),
        ];
    }
}
