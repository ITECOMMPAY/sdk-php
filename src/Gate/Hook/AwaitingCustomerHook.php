<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\OperationStatus;
use Ecommpay\Gate\GateCallback;

final class AwaitingCustomerHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return $callback->getOperationStatus() === OperationStatus::AWAITING_CUSTOMER_ACTION;
    }
}
