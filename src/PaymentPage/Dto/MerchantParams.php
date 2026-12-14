<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class MerchantParams
{
    public const REDIRECT_MODE_IFRAME = 'iframe';
    public const REDIRECT_MODE_PARENT_PAGE = 'parent_page';
    public const REDIRECT_MODE_BLANK_PAGE = 'blank_page';

    public const REDIRECT_MODES = [
        self::REDIRECT_MODE_IFRAME,
        self::REDIRECT_MODE_PARENT_PAGE,
        self::REDIRECT_MODE_BLANK_PAGE,
    ];

    public ?string $callbackUrl = null;
    public ?string $descriptor = null;
    public ?string $domain = null;
    public ?int $failEnabled = null;
    public ?string $failRedirectMode = null;
    public ?string $failUrl = null;
    public ?int $returnEnabled = null;
    public ?string $returnRedirectMode = null;
    public ?string $returnUrl = null;
    public ?int $successEnabled = null;
    public ?string $successRedirectMode = null;
    public ?string $successUrl = null;
    public ?string $data = null;

    public function __construct(
        ?string $callbackUrl = null,
        ?string $descriptor = null,
        ?string $domain = null,
        ?int $failEnabled = null,
        ?string $failRedirectMode = null,
        ?string $failUrl = null,
        ?int $returnEnabled = null,
        ?string $returnRedirectMode = null,
        ?string $returnUrl = null,
        ?int $successEnabled = null,
        ?string $successRedirectMode = null,
        ?string $successUrl = null,
        ?string $data = null
    ) {
        $this->callbackUrl = $callbackUrl;
        $this->descriptor = $descriptor;
        $this->domain = $domain;
        $this->failEnabled = $failEnabled;
        $this->failRedirectMode = $failRedirectMode;
        $this->failUrl = $failUrl;
        $this->returnEnabled = $returnEnabled;
        $this->returnRedirectMode = $returnRedirectMode;
        $this->returnUrl = $returnUrl;
        $this->successEnabled = $successEnabled;
        $this->successRedirectMode = $successRedirectMode;
        $this->successUrl = $successUrl;
        $this->data = $data;
    }
}
