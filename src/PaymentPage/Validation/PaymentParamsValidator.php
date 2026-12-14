<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\Choice;
use Ecommpay\Validation\Rule\CountryCode;
use Ecommpay\Validation\Rule\MaxLength;
use Ecommpay\Validation\Rule\Nested;
use Ecommpay\Validation\Rule\Regex;
use Ecommpay\Validation\Rule\Required;
use Ecommpay\Validation\Rule\Rules;
use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\Rule\Min;
use Ecommpay\Validation\ValidationContext;

final class PaymentParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        $requiredWhenModeNonTokenize = new When(
            fn (ValidationContext $context) => $context->getCurrent()->mode !== PaymentParams::MODE_CARD_TOKENIZE,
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
            'regionCode' => new CountryCode(),
            'debtAccount' => new Regex('/^[A-Za-z0-9]{1,10}$/', '%s must be alphanumeric and up to 10 characters long'),
            'cardHolder' => new MaxLength(255),
            'uuid' => new MaxLength(64),
            'motoType' => new Choice([1, 2]),
            'paymentDescription' => new MaxLength(255),
            'recurring' => new Nested(new RecurringParamsValidator()),
            'customer' => new Nested(new CustomerParamsValidator()),
            'billing' => new Nested(new BillingParamsValidator()),
            'redirect' => new Nested(new RedirectParamsValidator()),
            'recipient' => new Nested(new RecipientParamsValidator()),
            'sender' => new Nested(new SenderParamsValidator()),
            'merchant' => new Nested(new MerchantParamsValidator()),
            'identifyDoc' => new Nested(new IdentifyDocParamsValidator()),
        ];
    }
}
