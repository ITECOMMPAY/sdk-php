<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Ecommpay\Gate\GateCallback;

final class ThreeDsFrictionlessFlowHook extends AbstractHook
{
    public function isApplicable(GateCallback $callback): bool
    {
        return $callback->getValue('threeds2.iframe') !== null;
    }
}
