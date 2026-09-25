<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\Choice;
use Ecommpay\Validation\Rule\CountryCode;
use Ecommpay\Validation\Rule\DateFormat;
use Ecommpay\Validation\Rule\Email;
use Ecommpay\Validation\Rule\MaxLength;
use Ecommpay\Validation\Rule\Nested;
use Ecommpay\Validation\Rule\Regex;
use Ecommpay\Validation\Rule\Required;
use Ecommpay\Validation\Rule\Rules;
use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\Rule\Min;

class PaymentParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        $requiredWhenModeNonTokenize = new When(
            fn (PaymentParams $params) => $params->mode !== PaymentParams::MODE_CARD_TOKENIZE,
            new Required(),
        );

        return [
            'projectId' => new Min(1),
            'money' => $requiredWhenModeNonTokenize,
            'paymentId' => new Rules([
                $requiredWhenModeNonTokenize,
                new MaxLength(255),
            ]),
            'operationType' => new Choice(PaymentParams::OPERATION_TYPES),
            'mode' => new Choice(PaymentParams::MODES),
            'languageCode' => new Regex('/^([a-z]{2}|zh-hant)$/i', '%s must be a 2-letter ISO language code'),
            'customerPhone' => new Regex(
                '/^[0-9]{4,24}$/',
                '%s must contain only digits and be between 4 and 24 characters long',
            ),
            'regionCode' => new CountryCode(),
            'customerCountry' => new CountryCode(),
            'billingCountry' => new CountryCode(),
            'customerDayOfBirth' => new DateFormat('d-m-Y'),
            'redirectFailMode' => new Choice(PaymentParams::REDIRECT_FAIL_MODES),
            'redirectSuccessMode' => new Choice(PaymentParams::REDIRECT_SUCCESS_MODES),
            'redirectTokenizeMode' => new Choice(PaymentParams::REDIRECT_TOKENIZE_MODES),
            'paymentDescription' => new MaxLength(255),
            'customerId' => new When(
                fn (PaymentParams $params)
                    => $params->mode === PaymentParams::MODE_CARD_TOKENIZE || $params->mode === PaymentParams::MODE_PAYOUT,
                new Required(),
            ),
            'customerFirstName' => new MaxLength(255),
            'customerLastName' => new MaxLength(255),
            'customerEmail' => new Rules([
                new When(
                    fn (PaymentParams $params) => $params->mode === PaymentParams::MODE_PAYOUT,
                    new Required(),
                ),
                new Email(),
            ]),
            'customerState' => new MaxLength(255),
            'customerCity' => new MaxLength(255),
            'recurring' => new Nested(new RecurringParamsValidator()),
        ];
    }
}
