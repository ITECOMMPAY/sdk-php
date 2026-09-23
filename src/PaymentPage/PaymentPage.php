<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage;

use Ecommpay\Exception\SerializationException;
use Ecommpay\Exception\ValidationException;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;

class PaymentPage
{
    private PaymentPageUrlGenerator $urlGenerator;

    public function __construct(PaymentPageUrlGenerator $urlGenerator)
    {
        $this->urlGenerator = $urlGenerator;
    }

    /**
     * @throws ValidationException
     * @throws SerializationException
     */
    public function generatePaymentUrl(PaymentPageRequest $request): string
    {
        return $this->urlGenerator->generate($request);
    }
}
