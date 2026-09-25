<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

use DateTimeImmutable;
use Ecommpay\Money;

class PaymentParams
{
    public const OPERATION_TYPE_SALE = 'sale';
    public const OPERATION_TYPE_AUTH = 'auth';

    public const OPERATION_TYPES = [
        self::OPERATION_TYPE_SALE,
        self::OPERATION_TYPE_AUTH,
    ];

    public const MODE_PURCHASE = 'purchase';
    public const MODE_PAYOUT = 'payout';
    public const MODE_CARD_VERIFY = 'card_verify';
    public const MODE_CARD_TOKENIZE = 'card_tokenize';

    public const MODES = [
        self::MODE_PURCHASE,
        self::MODE_PAYOUT,
        self::MODE_CARD_VERIFY,
        self::MODE_CARD_TOKENIZE,
    ];

    public const REDIRECT_MODE_IFRAME = 'iframe';
    public const REDIRECT_MODE_PARENT_PAGE = 'parent_page';
    public const REDIRECT_MODE_BLANK_PAGE = 'blank_page';

    public const REDIRECT_FAIL_MODES = [
        self::REDIRECT_MODE_IFRAME,
        self::REDIRECT_MODE_PARENT_PAGE,
        self::REDIRECT_MODE_BLANK_PAGE,
    ];

    public const REDIRECT_SUCCESS_MODES = [
        self::REDIRECT_MODE_IFRAME,
        self::REDIRECT_MODE_PARENT_PAGE,
        self::REDIRECT_MODE_BLANK_PAGE,
    ];

    public const REDIRECT_TOKENIZE_MODES = [
        self::REDIRECT_MODE_IFRAME,
        self::REDIRECT_MODE_PARENT_PAGE,
    ];

    public int $projectId;
    public ?string $paymentId = null;
    public ?Money $money = null;
    public ?string $accountToken = null;
    public ?string $operationType = null;
    public ?string $cssModalWrap = null;
    public ?string $forcePaymentMethod = null;
    public ?string $languageCode = null;
    public ?string $merchantFailUrl = null;
    public ?string $merchantSuccessUrl = null;
    public ?string $mode = null;
    public ?string $targetElement = null;
    public ?string $paymentExtraParam = null;
    public ?string $paymentDescription = null;
    public ?string $regionCode = null;

    public ?bool $closeOnMissclick = null;
    public ?bool $forceAcsNewWindow = null;

    public ?array $bookingInfo = null;
    public ?DateTimeImmutable $bestBefore = null;

    public ?string $customerId = null;
    public ?string $customerFirstName = null;
    public ?string $customerLastName = null;
    public ?string $customerPhone = null;
    public ?string $customerEmail = null;
    public ?string $customerCountry = null;
    public ?string $customerState = null;
    public ?string $customerCity = null;
    public ?string $customerDayOfBirth = null;
    public ?int $customerSsn = null;

    public ?string $billingPostal = null;
    public ?string $billingCountry = null;
    public ?string $billingRegion = null;
    public ?string $billingCity = null;
    public ?string $billingAddress = null;

    public ?bool $redirect = null;

    public ?string $redirectFailMode = null;
    public ?string $redirectFailUrl = null;
    public ?string $redirectSuccessMode = null;
    public ?string $redirectSuccessUrl = null;
    public ?string $redirectTokenizeMode = null;
    public ?string $redirectTokenizeUrl = null;

    public ?bool $redirectOnMobile = null;

    public ?RecurringParams $recurring = null;

    public ?array $additionalParams = [];

    public function __construct(
        int $projectId,
        ?string $paymentId = null,
        ?Money $money = null,
        ?string $accountToken = null,
        ?string $operationType = null,
        ?string $cssModalWrap = null,
        ?string $forcePaymentMethod = null,
        ?string $languageCode = null,
        ?string $merchantFailUrl = null,
        ?string $merchantSuccessUrl = null,
        ?string $mode = null,
        ?string $targetElement = null,
        ?string $paymentExtraParam = null,
        ?string $paymentDescription = null,
        ?string $regionCode = null,
        ?bool $closeOnMissclick = null,
        ?bool $forceAcsNewWindow = null,
        ?array $bookingInfo = null,
        ?DateTimeImmutable $bestBefore = null,
        ?string $customerId = null,
        ?string $customerFirstName = null,
        ?string $customerLastName = null,
        ?string $customerPhone = null,
        ?string $customerEmail = null,
        ?string $customerCountry = null,
        ?string $customerState = null,
        ?string $customerCity = null,
        ?string $customerDayOfBirth = null,
        ?int $customerSsn = null,
        ?string $billingPostal = null,
        ?string $billingCountry = null,
        ?string $billingRegion = null,
        ?string $billingCity = null,
        ?string $billingAddress = null,
        ?bool $redirect = null,
        ?string $redirectFailMode = null,
        ?string $redirectFailUrl = null,
        ?string $redirectSuccessMode = null,
        ?string $redirectSuccessUrl = null,
        ?string $redirectTokenizeMode = null,
        ?string $redirectTokenizeUrl = null,
        ?bool $redirectOnMobile = null,
        ?RecurringParams $recurring = null,
        ?array $additionalParams = null
    ) {
        $this->projectId = $projectId;
        $this->paymentId = $paymentId;
        $this->money = $money;
        $this->accountToken = $accountToken;
        $this->operationType = $operationType;
        $this->cssModalWrap = $cssModalWrap;
        $this->forcePaymentMethod = $forcePaymentMethod;
        $this->languageCode = $languageCode;
        $this->merchantFailUrl = $merchantFailUrl;
        $this->merchantSuccessUrl = $merchantSuccessUrl;
        $this->mode = $mode;
        $this->targetElement = $targetElement;
        $this->paymentExtraParam = $paymentExtraParam;
        $this->paymentDescription = $paymentDescription;
        $this->regionCode = $regionCode;
        $this->closeOnMissclick = $closeOnMissclick;
        $this->forceAcsNewWindow = $forceAcsNewWindow;
        $this->bookingInfo = $bookingInfo;
        $this->bestBefore = $bestBefore;
        $this->customerId = $customerId;
        $this->customerFirstName = $customerFirstName;
        $this->customerLastName = $customerLastName;
        $this->customerPhone = $customerPhone;
        $this->customerEmail = $customerEmail;
        $this->customerCountry = $customerCountry;
        $this->customerState = $customerState;
        $this->customerCity = $customerCity;
        $this->customerDayOfBirth = $customerDayOfBirth;
        $this->customerSsn = $customerSsn;
        $this->billingPostal = $billingPostal;
        $this->billingCountry = $billingCountry;
        $this->billingRegion = $billingRegion;
        $this->billingCity = $billingCity;
        $this->billingAddress = $billingAddress;
        $this->redirect = $redirect;
        $this->redirectFailMode = $redirectFailMode;
        $this->redirectFailUrl = $redirectFailUrl;
        $this->redirectSuccessMode = $redirectSuccessMode;
        $this->redirectSuccessUrl = $redirectSuccessUrl;
        $this->redirectTokenizeMode = $redirectTokenizeMode;
        $this->redirectTokenizeUrl = $redirectTokenizeUrl;
        $this->redirectOnMobile = $redirectOnMobile;
        $this->recurring = $recurring;
        $this->additionalParams = $additionalParams;
    }
}
