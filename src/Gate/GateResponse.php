<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

final class GateResponse
{
    use HasDotAccess;

    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function getStatus(): ?string
    {
        return $this->data['status'] ?? null;
    }

    public function getRequestId(): ?string
    {
        return $this->data['request_id'] ?? null;
    }

    public function getPaymentId(): ?string
    {
        return $this->data['payment_id'] ?? null;
    }

    public function getRawData(): array
    {
        return $this->data;
    }
}
