<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use Ecommpay\PaymentPage\Dto\CustomerParams;

final class CustomerParamsSerializer extends AbstractSerializer
{
    /**
     * @throws SerializationException
     */
    public function serialize(CustomerParams $customer): array
    {
        $data = $this->convertDtoToArray($customer);

        if ($customer->accountInfo !== null) {
            $data['account_info'] = $this->convertArrayToBase64Json($customer->accountInfo);
        }

        if ($customer->mpiResult !== null) {
            $data['mpi_result'] = $this->convertArrayToBase64Json($customer->mpiResult);
        }

        if ($customer->shipping !== null) {
            $data['shipping'] = $this->convertArrayToBase64Json($customer->shipping);
        }

        return $this->withPrefix('customer_', $data);
    }
}
