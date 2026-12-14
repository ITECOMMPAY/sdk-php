<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\OperationType;
use Ecommpay\Gate\Enum\PaymentStatus;
use Ecommpay\Gate\GateCallback;

final class PaymentDeclineHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return
            in_array($callback->getOperationType(), [OperationType::SALE, OperationType::AUTH], true) &&
            $callback->getPaymentStatus() === PaymentStatus::DECLINE;
    }
}
