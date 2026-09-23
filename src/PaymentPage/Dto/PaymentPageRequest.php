<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

use DateTimeImmutable;

class PaymentPageRequest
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

    public ?int $projectId = null;
    public ?int $paymentAmount = null;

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
    public ?string $paymentCurrency = null;
    public ?string $paymentDescription = null;
    public ?string $paymentId = null;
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

    public ?Recurring $recurring = null;

    public array $additionalParams = [];
}
