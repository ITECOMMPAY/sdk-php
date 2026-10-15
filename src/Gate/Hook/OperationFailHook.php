<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\OperationStatus;
use Ecommpay\Gate\GateCallback;

final class OperationFailHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return
            in_array(
                $callback->getOperationStatus(),
                [
                    OperationStatus::DECLINE,
                    OperationStatus::EXTERNAL_ERROR,
                    OperationStatus::INTERNAL_ERROR,
                    OperationStatus::EXPIRED,
                ],
                true
            );
    }
}
