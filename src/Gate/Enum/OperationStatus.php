<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Enum;

final class OperationStatus
{
    public const PROCESSING = 'processing';
    public const AWAITING_APPROVAL = 'awaiting approval';
    public const AWAITING_3DS_RESULT = 'awaiting 3ds result';
    public const AWAITING_REDIRECT_RESULT = 'awaiting redirect result';
    public const AWAITING_CUSTOMER_ACTION = 'awaiting customer action';
    public const AWAITING_CLARIFICATION = 'awaiting clarification';
    public const EXTERNAL_PROCESSING = 'external processing';
    public const EXTERNAL_ERROR = 'external error';
    public const DECLINE = 'decline';
    public const SUCCESS = 'success';
    public const INTERNAL_ERROR = 'internal error';
    public const AWAITING_MERCHANT_AUTH = 'awaiting merchant auth';
    public const INVOICE_SENT = 'invoice sent';
    public const INVOICE_CANCELLED = 'invoice cancelled';
    public const EXPIRED = 'expired';
    public const AWAITING_PAYMENT = 'awaiting payment';
    public const AWAITING_PAYOUT_COMPLETION = 'awaiting payout completion';
}
