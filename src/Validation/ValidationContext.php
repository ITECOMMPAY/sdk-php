<?php

declare(strict_types=1);

namespace Ecommpay\Validation;

final class ValidationContext
{
    private object $current;

    private ?object $parent;

    public function __construct(object $current, ?object $parent = null)
    {
        $this->current = $current;
        $this->parent = $parent;
    }

    public function getCurrent(): object
    {
        return $this->current;
    }

    public function getParent(): ?object
    {
        return $this->parent;
    }
}
