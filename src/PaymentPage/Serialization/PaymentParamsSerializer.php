<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\Version;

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
            unset($data['money']);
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
            $data = array_merge(
                $data,
                $this->convertDtoToArray($params->customer, 'customer_')
            );
            unset($data['customer']);
        }

        if ($params->billing !== null) {
            $data = array_merge(
                $data,
                $this->convertDtoToArray($params->billing, 'billing_')
            );
            unset($data['billing']);
        }

        if ($params->redirect !== null) {
            unset($data['redirect']);
            $data = array_merge($data, $this->convertDtoToArray($params->redirect));
        }

        $this->assertNoRawObjects($data);

        $additionalParams = $data['additional_params'] ?? [];
        unset($data['additional_params']);

        return array_merge($data, $additionalParams);
    }
}
