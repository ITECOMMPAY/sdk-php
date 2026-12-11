<?php

declare(strict_types=1);

namespace Ecommpay;

final class Sanitizer
{
    private const SEMICOLON = ';';

    public static function removeSemicolons(array $params): array
    {
        $result = [];

        foreach ($params as $key => $value) {
            if (is_string($key)) {
                $key = str_replace(self::SEMICOLON, '', $key);
            }

            if (is_array($value)) {
                $value = self::removeSemicolons($value);
            } elseif (is_string($value)) {
                $value = str_replace(self::SEMICOLON, '', $value);
            }

            $result[$key] = $value;
        }

        return $result;
    }
}
