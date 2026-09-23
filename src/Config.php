<?php

declare(strict_types=1);

namespace Ecommpay;

class Config
{
    /** Base URL for generating the payment page link */
    public ?string $paymentPageUrl = null;

    /** Base URL for making requests to Gate */
    public ?string $gateUrl = null;

    /** Parameters that should be ignored when generating the signature */
    public array $signatureIgnoredParameters = [];

    /** You can specify the path to your own file containing currencies and their exponents */
    public ?string $currencyExponentsPath = null;
}
