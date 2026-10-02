<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class RecipientParams
{
    public ?string $address = null;
    public ?string $cardHolder = null;
    public ?string $city = null;
    public ?string $country = null;
    public ?string $dayOfBirth = null;
    public ?string $firstName = null;
    public ?string $lastName = null;
    public ?string $pan = null;
    public ?string $state = null;
    public ?string $stateCode = null;
    public ?string $walletId = null;
    public ?string $walletOwner = null;

    public function __construct(
        ?string $address = null,
        ?string $cardHolder = null,
        ?string $city = null,
        ?string $country = null,
        ?string $dayOfBirth = null,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $pan = null,
        ?string $state = null,
        ?string $stateCode = null,
        ?string $walletId = null,
        ?string $walletOwner = null
    ) {
        $this->address = $address;
        $this->cardHolder = $cardHolder;
        $this->city = $city;
        $this->country = $country;
        $this->dayOfBirth = $dayOfBirth;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->pan = $pan;
        $this->state = $state;
        $this->stateCode = $stateCode;
        $this->walletId = $walletId;
        $this->walletOwner = $walletOwner;
    }
}
