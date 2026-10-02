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
    public ?string $address = null;
    public ?string $accountNumber = null;
    public ?string $birthplace = null;
    public ?string $identificationLevel = null;
    public ?string $middleName = null;
    public ?string $street = null;
    public ?string $zip = null;
    public ?array $accountInfo = null;
    public ?array $mpiResult = null;
    public ?array $shipping = null;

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
        ?int $ssn = null,
        ?string $address = null,
        ?string $accountNumber = null,
        ?string $birthplace = null,
        ?string $identificationLevel = null,
        ?string $middleName = null,
        ?string $street = null,
        ?string $zip = null,
        ?array $accountInfo = null,
        ?array $mpiResult = null,
        ?array $shipping = null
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
        $this->address = $address;
        $this->accountNumber = $accountNumber;
        $this->birthplace = $birthplace;
        $this->identificationLevel = $identificationLevel;
        $this->middleName = $middleName;
        $this->street = $street;
        $this->zip = $zip;
        $this->accountInfo = $accountInfo;
        $this->mpiResult = $mpiResult;
        $this->shipping = $shipping;
    }
}
