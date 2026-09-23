<?php

declare(strict_types=1);

namespace Ecommpay;

use Ecommpay\Exception\SignatureException;

class Signature
{
    private const ITEMS_DELIMITER = ';';
    private const ALGORITHM = 'sha512';
    private const DEFAULT_IGNORED_PARAMETERS = ['frame_mode'];

    private string $secretKey;
    private array $ignoredParameters;

    public function __construct(string $secretKey, array $ignoredParameters = [])
    {
        $this->secretKey = $secretKey;
        $this->ignoredParameters = array_unique(
            array_merge(self::DEFAULT_IGNORED_PARAMETERS, $ignoredParameters),
        );
    }

    public function generate(array $params): string
    {
        $stringToSign = implode(self::ITEMS_DELIMITER, $this->prepareParams($params));
        return base64_encode(
            hash_hmac(self::ALGORITHM, $stringToSign, $this->secretKey, true),
        );
    }

    /**
     * @param array $params
     * @param string|null $signature If not specified, the signature will be searched for in $params
     * @return bool
     * @throws SignatureException
     */
    public function verify(array $params, ?string $signature = null): bool
    {
        if ($signature === null) {
            $signature = $params['signature'] ?? null;

            if (!is_string($signature)) {
                throw new SignatureException(
                    'Signature was not found in the provided parameters, or it is not a string',
                );
            }
        }

        // Remove signature from provided params anyway
        unset($params['signature']);

        return hash_equals($this->generate($params), $signature);
    }

    private function prepareParams(array $params, string $prefix = '', bool $sort = true): array
    {
        $paramsToSign = [];

        foreach ($params as $key => $value) {
            if ($this->shouldIgnoreParameter($key)) {
                continue;
            }

            $paramKey = ($prefix ? $prefix . ':' : '') . str_replace(':', '::', $key);
            if (is_array($value)) {
                $subArray = $this->prepareParams($value, $paramKey, false);
                $paramsToSign = array_merge($paramsToSign, $subArray);
            } else {
                if (is_bool($value)) {
                    $value = $value ? '1' : '0';
                } else {
                    $value = (string)$value;
                }

                $paramsToSign[$paramKey] = $paramKey . ':' . $value;
            }
        }

        if ($sort) {
            ksort($paramsToSign, SORT_NATURAL);
        }

        return $paramsToSign;
    }

    private function shouldIgnoreParameter(string $key): bool
    {
        if (in_array($key, $this->ignoredParameters, true)) {
            return true;
        }

        if (strpos($key, '_') === 0) {
            return true;
        }

        return false;
    }
}
