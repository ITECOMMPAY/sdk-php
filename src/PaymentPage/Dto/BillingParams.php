<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class BillingParams
{
    public ?string $postal = null;
    public ?string $country = null;
    public ?string $region = null;
    public ?string $city = null;
    public ?string $address = null;

    public function __construct(
        ?string $postal = null,
        ?string $country = null,
        ?string $region = null,
        ?string $city = null,
        ?string $address = null
    ) {
        $this->postal = $postal;
        $this->country = $country;
        $this->region = $region;
        $this->city = $city;
        $this->address = $address;
    }
}
