<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\CountryCode;
use Ecommpay\Validation\Rule\MaxLength;
use Ecommpay\Validation\Rule\Regex;
use Ecommpay\Validation\Rule\Required;
use Ecommpay\Validation\Rule\Rules;
use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\ValidationContext;

final class SenderParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'address' => new MaxLength(99),
            'city' => new MaxLength(25),
            'country' => new CountryCode(),
            'descriptor' => new MaxLength(25),
            'firstName' => new MaxLength(255),
            'lastName' => new MaxLength(255),
            'state' => new Rules([
                new When(
                    fn (ValidationContext $context) => $context->getCurrent()->country !== null,
                    new Required(),
                ),
                new Regex(
                    '/^[A-Z0-9]{1,3}$/',
                    '%s must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator'
                ),
            ]),
            'walletId' => new MaxLength(64),
            'zip' => new MaxLength(255),
        ];
    }
}
