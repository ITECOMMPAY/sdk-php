<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\RecurringParams;
use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\Choice;
use Ecommpay\Validation\Rule\DateFormat;
use Ecommpay\Validation\Rule\MaxLength;
use Ecommpay\Validation\Rule\Min;
use Ecommpay\Validation\Rule\Range;
use Ecommpay\Validation\Rule\Required;
use Ecommpay\Validation\Rule\Rules;
use Ecommpay\Validation\Rule\When;
use Ecommpay\Validation\ValidationContext;

final class RecurringParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'type' => new Choice(RecurringParams::TYPES),
            'period' => new Choice(RecurringParams::PERIODS),
            'amount' => new Min(1),
            'interval' => new Range(1, 100),
            'expiryDay' => new Range(1, 31),
            'expiryMonth' => new Range(1, 12),
            'expiryYear' => new Min((int)date('Y')),
            'scheduledPaymentId' => new MaxLength(255),
            'time' => new DateFormat('H:i:s'),
            'startDate' => new Rules([
                new DateFormat('d-m-Y'),
                new When(
                    fn (ValidationContext $context) => $context->getCurrent()->scheduledPaymentId !== null,
                    new Required(),
                ),
            ]),
        ];
    }
}
