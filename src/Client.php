<?php

declare(strict_types=1);

namespace Ecommpay;

use Ecommpay\Gate\Gate;
use Ecommpay\Gate\GateApiClient;
use Ecommpay\Gate\GateCallbackHandler;
use Ecommpay\PaymentPage\PaymentPage;
use Ecommpay\PaymentPage\PaymentPageUrlGenerator;
use Ecommpay\Exception\InvalidArgumentException;

class Client
{
    public PaymentPage $paymentPage;
    public Gate $gate;
    public AmountConverter $amountConverter;

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(string $secretKey, ?Config $config = null)
    {
        $config = $config ?? new Config();

        $signature = new Signature(
            $secretKey,
            $config->signatureIgnoredParameters,
        );

        $this->paymentPage = new PaymentPage(
            new PaymentPageUrlGenerator($signature, $config->paymentPageUrl),
        );

        $this->gate = new Gate(
            new GateApiClient($signature, $config->gateUrl),
            new GateCallbackHandler($signature),
        );

        $this->amountConverter = new AmountConverter($config->currencyExponentsPath);
    }
}
