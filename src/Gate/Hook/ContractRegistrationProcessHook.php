<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\Enum\OperationStatus;
use Ecommpay\Gate\Enum\OperationType;
use Ecommpay\Gate\GateCallback;

final class ContractRegistrationProcessHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return
            $callback->getOperationType() === OperationType::CONTRACT_REGISTRATION &&
            $callback->getOperationStatus() === OperationStatus::PROCESSING;
    }
}
