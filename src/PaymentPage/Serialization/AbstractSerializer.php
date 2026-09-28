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
            if ($value === null) {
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

    /**
     * @throws SerializationException
     */
    protected function assertNoRawObjects(array $data): void
    {
        foreach ($data as $key => $value) {
            if (is_object($value)) {
                throw new SerializationException(
                    sprintf('Field "%s" of type %s was not serialized', $key, get_class($value)),
                );
            }
        }
    }

    private function toSnakeCase(string $key): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $key));
    }
}
