<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

final class RecurringParams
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

    public function __construct(
        ?bool $register = null,
        ?string $type = null,
        ?string $period = null,
        ?int $amount = null,
        ?int $interval = null,
        ?string $time = null,
        ?string $startDate = null,
        ?int $expiryDay = null,
        ?int $expiryMonth = null,
        ?int $expiryYear = null,
        ?string $scheduledPaymentId = null
    ) {
        $this->register = $register;
        $this->type = $type;
        $this->period = $period;
        $this->amount = $amount;
        $this->interval = $interval;
        $this->time = $time;
        $this->startDate = $startDate;
        $this->expiryDay = $expiryDay;
        $this->expiryMonth = $expiryMonth;
        $this->expiryYear = $expiryYear;
        $this->scheduledPaymentId = $scheduledPaymentId;
    }
}
