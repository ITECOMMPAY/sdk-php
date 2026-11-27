<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage;

use Ecommpay\Exception\SerializationException;
use Ecommpay\Exception\ValidationException;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\PaymentPage\Serialization\PaymentParamsSerializer;
use Ecommpay\PaymentPage\Validation\PaymentParamsValidator;
use Ecommpay\Signer;

final class PaymentPage
{
    private Signer $signer;
    private string $baseUrl = 'https://paymentpage.ecommpay.com';

    public function __construct(string $secretKey, array $signatureIgnoredParams = [])
    {
        $this->signer = new Signer($secretKey, $signatureIgnoredParams);
    }

    /**
     * @throws SerializationException
     * @throws ValidationException
     */
    public function generatePaymentUrl(PaymentParams $params): string
    {
        (new PaymentParamsValidator())->validate($params);

        $data = (new PaymentParamsSerializer())->serialize($params);
        $data['signature'] = $this->signer->sign($data);

        return $this->baseUrl . '/payment?' . http_build_query($data);
    }

    public function setBaseUrl(string $baseUrl): void
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }
}
