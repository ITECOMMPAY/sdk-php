<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class CustomerParams
{
    public ?string $id = null;
    public ?string $firstName = null;
    public ?string $lastName = null;
    public ?string $phone = null;
    public ?string $email = null;
    public ?string $country = null;
    public ?string $state = null;
    public ?string $city = null;
    public ?string $dayOfBirth = null;
    public ?int $ssn = null;

    public function __construct(
        ?string $id = null,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $phone = null,
        ?string $email = null,
        ?string $country = null,
        ?string $state = null,
        ?string $city = null,
        ?string $dayOfBirth = null,
        ?int $ssn = null
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->phone = $phone;
        $this->email = $email;
        $this->country = $country;
        $this->state = $state;
        $this->city = $city;
        $this->dayOfBirth = $dayOfBirth;
        $this->ssn = $ssn;
    }
}
