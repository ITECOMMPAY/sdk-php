<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use Ecommpay\PaymentPage\Dto\CustomerParams;

final class CustomerParamsSerializer extends AbstractSerializer
{
    private const CONVERT_TO_BASE64_JSON = [
        'accountInfo',
        'mpiResult',
        'shipping',
    ];

    /**
     * @throws SerializationException
     */
    public function serialize(CustomerParams $customer): array
    {
        $data = $this->convertDtoToArray($customer);

        foreach (self::CONVERT_TO_BASE64_JSON as $field) {
            if ($customer->$field !== null) {
                $data[$this->toSnakeCase($field)] = $this->convertArrayToBase64Json($customer->$field);
            }
        }

        return $this->withPrefix('customer_', $data);
    }
}
