<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

use Ecommpay\Signature;

class GateApiClient
{
    private const DEFAULT_BASE_URL = 'https://api.ecommpay.com';

    private Signature $signature;
    private string $baseUrl;

    public function __construct(Signature $signature, ?string $baseUrl = null)
    {
        $this->signature = $signature;
        $this->baseUrl = $baseUrl ?? self::DEFAULT_BASE_URL;
    }
}
