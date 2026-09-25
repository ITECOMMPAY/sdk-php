<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage;

use Ecommpay\Exception\SerializationException;
use Ecommpay\Exception\ValidationException;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;
use Ecommpay\PaymentPage\Serialization\PaymentPageRequestSerializer;
use Ecommpay\PaymentPage\Validation\PaymentPageRequestValidator;
use Ecommpay\Signature;

class PaymentPage
{
    private const DEFAULT_BASE_URL = 'https://paymentpage.ecommpay.com';

    private Signature $signature;
    private string $baseUrl;

    public function __construct(
        string $secretKey,
        ?string $baseUrl = null,
        array $signatureIgnoredParams = []
    ) {
        $this->signature = new Signature($secretKey, $signatureIgnoredParams);
        $this->baseUrl = $baseUrl ?? self::DEFAULT_BASE_URL;
    }

    /**
     * @throws SerializationException
     * @throws ValidationException
     */
    public function generatePaymentUrl(PaymentPageRequest $request): string
    {
        (new PaymentPageRequestValidator())->validate($request);

        $params = (new PaymentPageRequestSerializer())->serialize($request);
        $params['signature'] = $this->signature->generate($params);

        return rtrim($this->baseUrl, '/') . '/payment?' . http_build_query($params);
    }
}
