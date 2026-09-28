<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Validation;

use Ecommpay\PaymentPage\Dto\RedirectParams;
use Ecommpay\Validation\AbstractValidator;
use Ecommpay\Validation\Rule\Choice;

final class RedirectParamsValidator extends AbstractValidator
{
    protected function rules(): array
    {
        return [
            'redirectFailMode' => new Choice(RedirectParams::REDIRECT_FAIL_MODES),
            'redirectSuccessMode' => new Choice(RedirectParams::REDIRECT_SUCCESS_MODES),
            'redirectTokenizeMode' => new Choice(RedirectParams::REDIRECT_TOKENIZE_MODES),
        ];
    }
}
