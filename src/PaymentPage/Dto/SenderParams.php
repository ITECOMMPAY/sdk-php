<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class SenderParams
{
    public ?string $address = null;
    public ?string $city = null;
    public ?string $country = null;
    public ?string $descriptor = null;
    public ?string $firstName = null;
    public ?string $lastName = null;
    public ?string $state = null;
    public ?string $walletId = null;
    public ?string $zip = null;

    public function __construct(
        ?string $address = null,
        ?string $city = null,
        ?string $country = null,
        ?string $descriptor = null,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $state = null,
        ?string $walletId = null,
        ?string $zip = null
    ) {
        $this->address = $address;
        $this->city = $city;
        $this->country = $country;
        $this->descriptor = $descriptor;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->state = $state;
        $this->walletId = $walletId;
        $this->zip = $zip;
    }
}
