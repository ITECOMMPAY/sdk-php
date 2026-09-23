<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage;

use Ecommpay\Exception\SerializationException;
use Ecommpay\Exception\ValidationException;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;
use Ecommpay\PaymentPage\Serialization\PaymentPageRequestSerializer;
use Ecommpay\PaymentPage\Validation\PaymentPageRequestValidator;
use Ecommpay\Signature;

class PaymentPageUrlGenerator
{
    private const DEFAULT_BASE_URL = 'https://paymentpage.ecommpay.com';

    private Signature $signature;
    private string $baseUrl;
    private PaymentPageRequestValidator $validator;
    private PaymentPageRequestSerializer $serializer;

    public function __construct(
        Signature $signature,
        ?string $baseUrl = null,
        ?PaymentPageRequestValidator $validator = null,
        ?PaymentPageRequestSerializer $serializer = null
    ) {
        $this->signature = $signature;
        $this->baseUrl = $baseUrl ?? self::DEFAULT_BASE_URL;
        $this->validator = $validator ?? new PaymentPageRequestValidator();
        $this->serializer = $serializer ?? new PaymentPageRequestSerializer();
    }

    /**
     * @throws SerializationException
     * @throws ValidationException
     */
    public function generate(PaymentPageRequest $request): string
    {
        $this->validator->validate($request);

        $params = $this->serializer->serialize($request);
        $params['signature'] = $this->signature->generate($params);

        return rtrim($this->baseUrl, '/') . '/payment?' . http_build_query($params);
    }
}
