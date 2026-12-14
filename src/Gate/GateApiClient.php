<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

use Ecommpay\Sanitizer;
use Ecommpay\Signer;
use Ecommpay\Version;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use JsonException;
use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\NetworkException;
use Ecommpay\Exception\GateApiException;

final class GateApiClient
{
    private const TERMINAL_NAME = 'sdk_php';

    private Signer $signer;
    private string $baseUrl = 'https://api.ecommpay.com';

    private ClientInterface $httpClient;
    private RequestFactoryInterface $requestFactory;
    private StreamFactoryInterface $streamFactory;

    public function __construct(
        string $secretKey,
        array $signatureIgnoredParams = [],
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null
    ) {
        $this->signer = new Signer($secretKey, $signatureIgnoredParams);
        $this->httpClient = $httpClient ?? Psr18ClientDiscovery::find();
        $this->requestFactory = $requestFactory ?? Psr17FactoryDiscovery::findRequestFactory();
        $this->streamFactory = $streamFactory ?? Psr17FactoryDiscovery::findStreamFactory();
    }

    /**
     * @throws GateApiException
     * @throws NetworkException
     * @throws InvalidArgumentException
     */
    public function send(string $path, array $data): GateResponse
    {
        $data = $this->addSdkInfo($data);
        $data = Sanitizer::removeSemicolons($data);
        $data = $this->signData($data);

        try {
            $jsonBody = json_encode($data, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new InvalidArgumentException('Unable to encode request body to JSON: ' . $e->getMessage(), 0, $e);
        }

        $body = $this->streamFactory->createStream($jsonBody);

        $request = $this->requestFactory
            ->createRequest('POST', $this->baseUrl . '/' . trim($path, '/'))
            ->withHeader('Content-Type', 'application/json')
            ->withHeader('Accept', 'application/json')
            ->withBody($body);

        try {
            $response = $this->httpClient->sendRequest($request);
        } catch (ClientExceptionInterface $e) {
            throw new NetworkException('HTTP request failed: ' . $e->getMessage(), 0, $e);
        }

        return $this->parseResponse($response);
    }

    /**
     * @throws GateApiException
     */
    private function parseResponse(ResponseInterface $response): GateResponse
    {
        $statusCode = $response->getStatusCode();
        $rawBody = (string)$response->getBody();

        try {
            $decoded = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new GateApiException(
                sprintf('Invalid JSON response (status %d): %s', $statusCode, $rawBody),
                $statusCode,
                null,
                $e
            );
        }

        if ($statusCode >= 400) {
            $message = $decoded['message'] ?? sprintf('API error with status %d', $statusCode);
            $apiErrorCode = $decoded['code'] ?? null;

            throw new GateApiException($message, $statusCode, $apiErrorCode);
        }

        return new GateResponse($decoded);
    }

    private function addSdkInfo(array $data): array
    {
        $data['terminal']['name'] = self::TERMINAL_NAME;

        $version = Version::current();
        if ($version !== null) {
            $data['terminal']['sdk_version'] = $version;
        }

        return $data;
    }

    private function signData(array $data): array
    {
        $signature = $this->signer->sign($data);

        if (isset($data['general'])) {
            $data['general']['signature'] = $signature;
        } elseif (isset($data['customer'])) {
            $data['customer']['signature'] = $signature;
        } else {
            $data['signature'] = $signature;
        }

        return $data;
    }

    public function setBaseUrl(string $baseUrl): void
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }
}
