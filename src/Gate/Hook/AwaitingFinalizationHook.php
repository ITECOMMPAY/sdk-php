<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\PaymentStatus;
use Ecommpay\Gate\GateCallback;

final class AwaitingFinalizationHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return $callback->getPaymentStatus() === PaymentStatus::AWAITING_FINALIZATION;
    }
}
