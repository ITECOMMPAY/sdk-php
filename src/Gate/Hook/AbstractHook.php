<?php

declare(strict_types=1);

namespace Ecommpay\Gate\Hook;

use Closure;
use Ecommpay\Gate\GateCallback;

abstract class AbstractHook
{
    private Closure $callable;

    abstract public function isApplicable(GateCallback $callback): bool;

    public function __construct(callable $callable)
    {
        $this->callable = Closure::fromCallable($callable);
    }

    public function run(GateCallback $gateCallback): void
    {
        ($this->callable)($gateCallback);
    }
}
