<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;
use Ecommpay\Version;

class PaymentPageRequestSerializer extends AbstractSerializer
{
    private const INTERFACE_TYPE = 23;

    /**
     * @throws SerializationException
     */
    public function serialize(PaymentPageRequest $request): array
    {
        $params = $this->convertDtoToArray($request);

        $params['interface_type'] = $this->convertArrayToJson(['id' => self::INTERFACE_TYPE]);
        $params['_sdk_version'] = Version::current();

        if ($request->money !== null) {
            $params['payment_amount'] = $request->money->getMinorAmount();
            $params['payment_currency'] = $request->money->getCurrency();
            unset($params['money']);
        }

        if ($request->bestBefore !== null) {
            $params['best_before'] = $request->bestBefore->format('c');
        }

        if ($request->bookingInfo !== null) {
            $params['booking_info'] = $this->convertArrayToBase64Json($request->bookingInfo);
        }

        if ($request->recurring !== null) {
            $params['recurring'] = $this->convertArrayToJson(
                $this->convertDtoToArray($request->recurring),
            );
        }

        $this->assertNoRawObjects($params);

        $additionalParams = $params['additional_params'] ?? [];
        unset($params['additional_params']);

        return array_merge($params, $additionalParams);
    }
}
