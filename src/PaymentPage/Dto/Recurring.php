<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

class Recurring
{
    public const TYPE_REGULAR = 'R';
    public const TYPE_ONE_CLICK = 'C';
    public const TYPE_AUTO_PURCHASE = 'U';

    public const TYPES = [
        self::TYPE_REGULAR,
        self::TYPE_ONE_CLICK,
        self::TYPE_AUTO_PURCHASE,
    ];

    public const PERIOD_DAILY = 'D';
    public const PERIOD_WEEKLY = 'W';
    public const PERIOD_MONTHLY = 'M';
    public const PERIOD_QUARTERLY = 'Q';
    public const PERIOD_ANNUALLY = 'Y';

    public const PERIODS = [
        self::PERIOD_DAILY,
        self::PERIOD_WEEKLY,
        self::PERIOD_MONTHLY,
        self::PERIOD_QUARTERLY,
        self::PERIOD_ANNUALLY,
    ];

    public ?bool $register = null;
    public ?string $type = null;
    public ?string $period = null;
    public ?int $amount = null;
    public ?int $interval = null;
    public ?string $time = null;
    public ?string $startDate = null;
    public ?int $expiryDay = null;
    public ?int $expiryMonth = null;
    public ?int $expiryYear = null;
    public ?string $scheduledPaymentId = null;
}
