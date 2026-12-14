<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\CountryCode;
use Ecommpay\Validation\Rule\DateFormat;
use Ecommpay\Validation\Rule\MaxLength;
use Ecommpay\Validation\Rule\Regex;

final class RecipientParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'address' => new MaxLength(99),
            'cardHolder' => new MaxLength(255),
            'city' => new MaxLength(25),
            'country' => new CountryCode(),
            'dayOfBirth' => new DateFormat('d-m-Y'),
            'firstName' => new MaxLength(255),
            'lastName' => new MaxLength(255),
            'pan' => new Regex(
                '/^[0-9]{15,19}$/',
                '%s must be specified as is, without masked characters, spaces, or other separators and be between 15 and 19 characters long'
            ),
            'state' => new Regex(
                '/^[A-Z0-9]{1,3}$/',
                '%s must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator'
            ),
            'stateCode' => new Regex(
                '/^[A-Z0-9]{1,3}$/',
                '%s must be a 3166-2 ISO code, without the two-letter country code and the hyphen-minus used as a separator'
            ),
            'walletId' => new MaxLength(64),
            'walletOwner' => new MaxLength(255),
        ];
    }
}
