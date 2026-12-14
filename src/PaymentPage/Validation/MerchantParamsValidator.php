<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\MerchantParams;
use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\Choice;
use Ecommpay\Validation\Rule\MaxLength;

final class MerchantParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'descriptor' => new MaxLength(25),
            'failEnabled' => new Choice([0, 1, 2]),
            'failRedirectMode' => new Choice(MerchantParams::REDIRECT_MODES),
            'returnEnabled' => new Choice([0, 1, 2]),
            'returnRedirectMode' => new Choice(MerchantParams::REDIRECT_MODES),
            'successEnabled' => new Choice([0, 1, 2]),
            'successRedirectMode' => new Choice(MerchantParams::REDIRECT_MODES),
        ];
    }
}
