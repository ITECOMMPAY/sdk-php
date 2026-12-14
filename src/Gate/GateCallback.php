<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

final class GateCallback
{
    use HasDotAccess;

    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function getRawData(): array
    {
        return $this->data;
    }

    public function getPaymentData(): ?array
    {
        return is_array($this->data['payment'] ?? null) ? $this->data['payment'] : null;
    }

    public function getPaymentStatus(): ?string
    {
        return $this->data['payment']['status'] ?? null;
    }

    public function getPaymentId(): ?string
    {
        return $this->data['payment']['id'] ?? null;
    }

    public function getPaymentMethod(): ?string
    {
        return $this->data['payment']['method'] ?? null;
    }

    public function getOperationId(): ?int
    {
        return isset($this->data['operation']['id']) ? (int)$this->data['operation']['id'] : null;
    }

    public function getOperationStatus(): ?string
    {
        return $this->data['operation']['status'] ?? null;
    }

    public function getOperationType(): ?string
    {
        return $this->data['operation']['type'] ?? null;
    }

    public function getRecurringId(): ?int
    {
        return isset($this->data['recurring']['id']) ? (int)$this->data['recurring']['id'] : null;
    }

    public function getPaymentAmount(): ?int
    {
        return isset($this->data['payment']['sum']['amount']) ? (int)$this->data['payment']['sum']['amount'] : null;
    }

    public function getPaymentCurrency(): ?string
    {
        return $this->data['payment']['sum']['currency'] ?? null;
    }

    public function getInitialAmount(): ?int
    {
        return isset($this->data['operation']['sum_initial']['amount']) ? (int)$this->data['operation']['sum_initial']['amount'] : null;
    }

    public function getInitialCurrency(): ?string
    {
        return $this->data['operation']['sum_initial']['currency'] ?? null;
    }

    public function getConvertedAmount(): ?int
    {
        return isset($this->data['operation']['sum_converted']['amount']) ? (int)$this->data['operation']['sum_converted']['amount'] : null;
    }

    public function getConvertedCurrency(): ?string
    {
        return $this->data['operation']['sum_converted']['currency'] ?? null;
    }

    public function getOperationMessage(): ?string
    {
        return $this->data['operation']['message'] ?? null;
    }

    public function getCustomerData(): ?array
    {
        return is_array($this->data['customer'] ?? null) ? $this->data['customer'] : null;
    }
}
