<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\Sanitizer;
use Ecommpay\Version;

/**
 * This class converts the DTO into an array of parameters, which is then used to construct the payment page link.
 */
final class PaymentParamsSerializer extends AbstractSerializer
{
    private const DEFAULT_INTERFACE_TYPE = 23;

    private const CONVERT_TO_JSON = [
        'paymentMethodsOptions',
        'additionalInfo'
    ];

    private const CONVERT_TO_BASE64_JSON = [
        'bookingInfo',
        'receiptData',
        'purchaseData',
        'paymentMerchantRisk'
    ];

    private const CONVERT_NESTED_DTO_WITH_PREFIXES = [
        'billing' => 'billing_',
        'recipient' => 'recipient_',
        'sender' => 'sender_',
        'merchant' => 'merchant_',
        'avs' => 'avs_',
        'identifyDoc' => 'identify_doc_',
    ];

    /**
     * @throws SerializationException
     */
    public function serialize(PaymentParams $payment): array
    {
        $data = $this->convertDtoToArray($payment);

        if (!isset($data['interface_type']['id'])) {
            $data['interface_type']['id'] = self::DEFAULT_INTERFACE_TYPE;
        }

        $data['interface_type'] = $this->convertArrayToJson($data['interface_type']);

        $version = Version::current();
        if ($version !== null) {
            $data['_sdk_version'] = $version;
        }

        if ($payment->money !== null) {
            $data['payment_amount'] = $payment->money->getMinorAmount();
            $data['payment_currency'] = $payment->money->getCurrency();
        }

        if ($payment->bestBefore !== null) {
            $data['best_before'] = $payment->bestBefore->format('c');
        }

        if ($payment->recurring !== null) {
            $data['recurring'] = $this->convertArrayToJson(
                $this->convertDtoToArray($payment->recurring),
            );
        }

        foreach (self::CONVERT_TO_JSON as $field) {
            if ($payment->$field !== null) {
                $data[$this->toSnakeCase($field)] = $this->convertArrayToJson($payment->$field);
            }
        }

        foreach (self::CONVERT_TO_BASE64_JSON as $field) {
            if ($payment->$field !== null) {
                $data[$this->toSnakeCase($field)] = $this->convertArrayToBase64Json($payment->$field);
            }
        }

        foreach (self::CONVERT_NESTED_DTO_WITH_PREFIXES as $field => $prefix) {
            if ($payment->$field !== null) {
                $data += $this->withPrefix(
                    $prefix,
                    $this->convertDtoToArray($payment->$field)
                );
            }
        }

        if ($payment->customer !== null) {
            $data += (new CustomerParamsSerializer())->serialize($payment->customer);
        }

        if ($payment->redirect !== null) {
            $data += $this->convertDtoToArray($payment->redirect);
        }

        $data = $this->boolToInt($data);

        $additionalParams = $data['additional_params'] ?? [];
        unset($data['additional_params']);

        $data = array_merge($data, $additionalParams);

        return Sanitizer::removeSemicolons($data);
    }
}
