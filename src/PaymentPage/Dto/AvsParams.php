<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class AvsParams
{
    public ?string $postCode = null;
    public ?string $streetAddress = null;

    public function __construct(
        ?string $postCode = null,
        ?string $streetAddress = null
    ) {
        $this->postCode = $postCode;
        $this->streetAddress = $streetAddress;
    }
}
