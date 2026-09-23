<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

use Ecommpay\Signature;

class GateCallbackHandler
{
    private Signature $signature;

    public function __construct(Signature $signature)
    {
        $this->signature = $signature;
    }

    public function handle(array $data): GateCallback
    {
        // 1. Validate signature
        // 2. Validate required fields
        // 3. Parse data
        // 4. Map status
        // 5. Create GateCallback

        return new GateCallback();
    }
}
