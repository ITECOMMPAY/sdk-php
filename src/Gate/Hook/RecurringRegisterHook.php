<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\OperationStatus;
use Ecommpay\Gate\Enum\OperationType;
use Ecommpay\Gate\GateCallback;

final class RecurringRegisterHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return
            in_array($callback->getOperationType(), [OperationType::SALE, OperationType::AUTH], true) &&
            $callback->getOperationStatus() === OperationStatus::SUCCESS &&
            $callback->getRecurringId() !== null;
    }
}
