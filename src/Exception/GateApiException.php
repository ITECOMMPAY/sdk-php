<?php

declare(strict_types=1);

namespace Ecommpay\Exception;

use Throwable;

final class GateApiException extends EcommpayException
{
    private int $httpStatusCode;
    private ?string $apiErrorCode;

    public function __construct(
        string $message,
        int $httpStatusCode = 0,
        ?string $apiErrorCode = null,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
        $this->httpStatusCode = $httpStatusCode;
        $this->apiErrorCode = $apiErrorCode;
    }

    public function getHttpStatusCode(): int
    {
        return $this->httpStatusCode;
    }

    public function getApiErrorCode(): ?string
    {
        return $this->apiErrorCode;
    }
}
