<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\Version;

/**
 * This class converts the DTO into an array of parameters, which is then used to construct the payment page link.
 */
final class PaymentParamsSerializer extends AbstractSerializer
{
    private const INTERFACE_TYPE = 23;

    /**
     * @throws SerializationException
     */
    public function serialize(PaymentParams $params): array
    {
        $data = $this->convertDtoToArray($params);

        $data['interface_type'] = $this->convertArrayToJson(['id' => self::INTERFACE_TYPE]);
        $data['_sdk_version'] = Version::current();

        if ($params->money !== null) {
            $data['payment_amount'] = $params->money->getMinorAmount();
            $data['payment_currency'] = $params->money->getCurrency();
        }

        if ($params->bestBefore !== null) {
            $data['best_before'] = $params->bestBefore->format('c');
        }

        if ($params->bookingInfo !== null) {
            $data['booking_info'] = $this->convertArrayToBase64Json($params->bookingInfo);
        }

        if ($params->receiptData !== null) {
            $data['receipt_data'] = $this->convertArrayToBase64Json($params->receiptData);
        }

        if ($params->purchaseData !== null) {
            $data['purchase_data'] = $this->convertArrayToBase64Json($params->purchaseData);
        }

        if ($params->paymentMethodsOptions !== null) {
            $data['payment_methods_options'] = $this->convertArrayToJson($params->paymentMethodsOptions);
        }

        if ($params->paymentMerchantRisk !== null) {
            $data['payment_merchant_risk'] = $this->convertArrayToBase64Json($params->paymentMerchantRisk);
        }

        if ($params->additionalInfo !== null) {
            $data['additional_info'] = $this->convertArrayToJson($params->additionalInfo);
        }

        if ($params->recurring !== null) {
            $data['recurring'] = $this->convertArrayToJson(
                $this->convertDtoToArray($params->recurring),
            );
        }

        if ($params->customer !== null) {
            $data += (new CustomerParamsSerializer())->serialize($params->customer);
        }

        if ($params->billing !== null) {
            $data += $this->withPrefix(
                'billing_',
                $this->convertDtoToArray($params->billing)
            );
        }

        if ($params->redirect !== null) {
            $data += $this->convertDtoToArray($params->redirect);
        }

        if ($params->recipient !== null) {
            $data += $this->withPrefix(
                'recipient_',
                $this->convertDtoToArray($params->recipient)
            );
        }

        if ($params->sender !== null) {
            $data += $this->withPrefix(
                'sender_',
                $this->convertDtoToArray($params->sender)
            );
        }

        if ($params->merchant !== null) {
            $data += $this->withPrefix(
                'merchant_',
                $this->convertDtoToArray($params->merchant)
            );
        }

        if ($params->avs !== null) {
            $data += $this->withPrefix(
                'avs_',
                $this->convertDtoToArray($params->avs)
            );
        }

        if ($params->identifyDoc !== null) {
            $data += $this->withPrefix(
                'identify_doc_',
                $this->convertDtoToArray($params->identifyDoc)
            );
        }

        $additionalParams = $data['additional_params'] ?? [];
        unset($data['additional_params']);

        return array_merge($data, $additionalParams);
    }
}
