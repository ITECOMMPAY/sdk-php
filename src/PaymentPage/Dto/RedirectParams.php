<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class RedirectParams
{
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

    public ?bool $redirect = null;
    public ?bool $redirectOnMobile = null;
    public ?string $redirectFailMode = null;
    public ?string $redirectFailUrl = null;
    public ?string $redirectSuccessMode = null;
    public ?string $redirectSuccessUrl = null;
    public ?string $redirectTokenizeMode = null;
    public ?string $redirectTokenizeUrl = null;

    public function __construct(
        ?bool $redirect = null,
        ?bool $redirectOnMobile = null,
        ?string $redirectFailMode = null,
        ?string $redirectFailUrl = null,
        ?string $redirectSuccessMode = null,
        ?string $redirectSuccessUrl = null,
        ?string $redirectTokenizeMode = null,
        ?string $redirectTokenizeUrl = null
    ) {
        $this->redirect = $redirect;
        $this->redirectOnMobile = $redirectOnMobile;
        $this->redirectFailMode = $redirectFailMode;
        $this->redirectFailUrl = $redirectFailUrl;
        $this->redirectSuccessMode = $redirectSuccessMode;
        $this->redirectSuccessUrl = $redirectSuccessUrl;
        $this->redirectTokenizeMode = $redirectTokenizeMode;
        $this->redirectTokenizeUrl = $redirectTokenizeUrl;
    }
}
