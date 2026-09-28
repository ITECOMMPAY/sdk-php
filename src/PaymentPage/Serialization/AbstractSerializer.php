<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Serialization;

use Ecommpay\Exception\SerializationException;
use JsonException;

abstract class AbstractSerializer
{
    protected function convertDtoToArray(object $dto, ?string $prefix = null): array
    {
        $result = [];

        foreach ((array)$dto as $key => $value) {
            if ($value === null || is_object($value)) {
                continue;
            }

            if (is_bool($value)) {
                $value = (int)$value;
            }

            $snakeKey = ($prefix ?: '') . $this->toSnakeCase($key);
            $result[$snakeKey] = $value;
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

    private function toSnakeCase(string $key): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $key));
    }
}
