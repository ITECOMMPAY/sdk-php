<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class IdentifyDocParams
{
    public ?string $issueCountry = null;
    public ?string $number = null;

    public function __construct(
        ?string $issueCountry = null,
        ?string $number = null
    ) {
        $this->issueCountry = $issueCountry;
        $this->number = $number;
    }
}
