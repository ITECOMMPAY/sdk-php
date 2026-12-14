<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\OperationStatus;
use Ecommpay\Gate\Enum\OperationType;
use Ecommpay\Gate\GateCallback;

final class PaymentConfirmationProcessHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return
            $callback->getOperationType() === OperationType::PAYMENT_CONFIRMATION &&
            $callback->getOperationStatus() !== null &&
            !in_array(
                $callback->getOperationStatus(),
                [OperationStatus::SUCCESS, OperationStatus::DECLINE],
                true
            );
    }
}
