<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Enum;

final class PaymentStatus
{
    public const PROCESSING = 'processing';
    public const AWAITING_APPROVAL = 'awaiting approval';
    public const AWAITING_CLARIFY = 'awaiting clarify data';
    public const AWAITING_3DS_RESULT = 'awaiting 3ds result';
    public const AWAITING_MERCHANT_AUTH = 'awaiting merchant auth';
    public const AWAITING_REDIRECT_RESULT = 'awaiting redirect result';
    public const AWAITING_CUSTOMER_ACTION = 'awaiting customer action';
    public const AWAITING_CLARIFICATION = 'awaiting clarification';
    public const AWAITING_CAPTURE = 'awaiting capture';
    public const EXTERNAL_PROCESSING = 'external processing';
    public const SCHEDULED_RECURRING_PROCESSING = 'scheduled recurring processing';
    public const SUCCESS = 'success';
    public const PARTIALLY_PAID = 'partially paid';
    public const PARTIALLY_PAID_OUT = 'partially paid out';
    public const DECLINE = 'decline';
    public const ERROR = 'error';
    public const CANCELED = 'canceled';
    public const REVERSED = 'reversed';
    public const PARTIALLY_REFUNDED = 'partially refunded';
    public const PARTIALLY_REVERSED = 'partially reversed';
    public const REFUNDED = 'refunded';
    public const AWAITING_CUSTOMER = 'awaiting customer';
    public const INTERNAL_ERROR = 'internal error';
    public const EXTERNAL_ERROR = 'external error';
    public const INVOICE_SENT = 'invoice sent';
    public const INVOICE_CANCELLED = 'invoice cancelled';
    public const AWAITING_PAYMENT = 'awaiting payment';
    public const EXPIRED = 'expired';
    public const AWAITING_RETRY = 'awaiting retry';
    public const AWAITING_CLEARING = 'awaiting clearing';
    public const AWAITING_PARTIALLY_CLEARING = 'awaiting partially clearing';
    public const CLEARING_PROCESSING = 'processing clearing';
    public const AWAITING_CONFIRMATION = 'awaiting confirmation';
    public const AWAITING_FINALIZATION = 'awaiting finalization';
    public const AWAITING_PAYOUT_COMPLETION = 'awaiting payout completion';
}
