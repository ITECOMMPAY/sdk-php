<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use JsonException;

abstract class AbstractSerializer
{
    /**
     * @throws SerializationException
     */
    protected function convertDtoToArray(object $dto): array
    {
        $result = [];

        foreach (get_object_vars($dto) as $key => $value) {
            if ($value === null) {
                continue;
            }

            // Skip nested objects - serialize it separately
            if (is_object($value)) {
                continue;
            }

            $result[$this->toSnakeCase($key)] = $value;
        }

        return $result;
    }

    /**
     * @throws SerializationException
     */
    protected function convertArrayToJson(array $data): string
    {
        try {
            return json_encode($data, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new SerializationException('Could not encode field as JSON', 0, $e);
        }
    }

    /**
     * @throws SerializationException
     */
    protected function convertArrayToBase64Json(array $data): string
    {
        return base64_encode(
            $this->convertArrayToJson($data),
        );
    }

    /**
     * @throws SerializationException
     */
    protected function toSnakeCase(string $key): string
    {
        $snakeCaseKey = preg_replace('/(?<!^)[A-Z]/', '_$0', $key);
        if ($snakeCaseKey === null) {
            throw new SerializationException('Could not convert key to snake case');
        }
        return strtolower($snakeCaseKey);
    }

    protected function withPrefix(string $prefix, array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            $result[$prefix . $key] = $value;
        }
        return $result;
    }

    protected function boolToInt(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_bool($value)) {
                $data[$key] = (int)$value;
            }
        }
        return $data;
    }
}
