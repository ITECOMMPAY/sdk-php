<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\CountryCode;
use Ecommpay\Validation\Rule\DateFormat;
use Ecommpay\Validation\Rule\Email;
use Ecommpay\Validation\Rule\MaxLength;
use Ecommpay\Validation\Rule\Regex;
use Ecommpay\Validation\Rule\Required;
use Ecommpay\Validation\Rule\Rules;
use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\ValidationContext;

final class CustomerParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'phone' => new Regex(
                '/^[0-9]{4,24}$/',
                '%s must contain only digits and be between 4 and 24 characters long',
            ),
            'country' => new CountryCode(),
            'dayOfBirth' => new DateFormat('d-m-Y'),
            'firstName' => new MaxLength(255),
            'lastName' => new MaxLength(255),
            'state' => new MaxLength(255),
            'city' => new MaxLength(255),
            'id' => new When(
                static function (ValidationContext $context) {
                    return (
                        $context->getParent() instanceof PaymentParams &&
                        in_array(
                            $context->getParent()->mode,
                            [PaymentParams::MODE_CARD_TOKENIZE, PaymentParams::MODE_PAYOUT],
                            true
                        )
                    );
                },
                new Required(),
            ),
            'email' => new Rules([
                new When(
                    static function (ValidationContext $context) {
                        return (
                            $context->getParent() instanceof PaymentParams &&
                            $context->getParent()->mode === PaymentParams::MODE_PAYOUT
                        );
                    },
                    new Required(),
                ),
                new Email(),
            ]),
            'address' => new MaxLength(255),
            'birthplace' => new MaxLength(255),
            'identificationLevel' => new MaxLength(255),
            'middleName' => new MaxLength(255),
            'street' => new MaxLength(255),
            'zip' => new MaxLength(10),
        ];
    }
}
