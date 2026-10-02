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

        $additionalParams = $data['additional_params'] ?? [];
        unset($data['additional_params']);

        return array_merge($data, $additionalParams);
    }
}
