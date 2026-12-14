<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\OperationStatus;
use Ecommpay\Gate\GateCallback;

final class OperationProcessHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return
            $callback->getOperationStatus() !== null &&
            !in_array(
                $callback->getOperationStatus(),
                [
                    OperationStatus::SUCCESS,
                    OperationStatus::DECLINE,
                    OperationStatus::EXTERNAL_ERROR,
                    OperationStatus::INTERNAL_ERROR,
                    OperationStatus::EXPIRED,
                ],
                true
            );
    }
}
