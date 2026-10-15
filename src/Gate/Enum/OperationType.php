<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Enum;

final class OperationType
{
    public const SALE = 'sale';
    public const RECURRING = 'recurring';
    public const RECURRING_CANCEL = 'recurring_cancel';
    public const RECURRING_UPDATE = 'recurring_update';
    public const COMPLETE = 'complete';
    public const AUTH = 'auth';
    public const CAPTURE = 'capture';
    public const PAYOUT = 'payout';
    public const PAYOUT_REVERSAL = 'payout reversal';
    public const CANCEL = 'cancel';
    public const REVERSAL = 'reversal';
    public const REFUND = 'refund';
    public const REFUND_REVERSE = 'refund reversal';
    public const ACCOUNT_VERIFICATION = 'account verification';
    public const CREATE_CASH_VOUCHER = 'create_cash_voucher';
    public const INCREMENTAL = 'incremental';
    public const DECREMENTAL = 'decremental';
    public const INVOICE = 'invoice';
    public const PAYMENT_CONFIRMATION = 'payment confirmation';
    public const CONTRACT_REGISTRATION = 'contract registration';
    public const THREE_DS_AUTHENTICATION = 'three_ds_authentication';
}
