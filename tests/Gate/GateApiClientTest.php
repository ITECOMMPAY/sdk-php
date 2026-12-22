<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\Gate;

use Ecommpay\Exception\GateApiException;
use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\NetworkException;
use Ecommpay\Gate\GateApiClient;
use PHPUnit\Framework\TestCase;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use Http\Mock\Client as MockClient;
use Http\Client\Exception\NetworkException as HttpNetworkException;
use Psr\Http\Message\RequestInterface;
use JsonException;

class GateApiClientTest extends TestCase
{
    public function testSuccessfulResponse(): void
    {
        $mockClient = new MockClient();
        $mockClient->addResponse(
            new Response(
                200,
                ['Content-Type' => 'application/json'],
                '{
                  "status": "success",
                  "request_id": "47d9f273786ff7b62f7be57525385256ab981dfa-9e09daa60ccb2bfb8fe36e0f18bde15a272d9c27-00000001",
                  "project_id": 1,
                  "payment_id": "62486335"
                }'
            )
        );

        $gate = $this->createApiClient($mockClient);

        $data = [
            'general' => [
                'project_id' => 1,
                'payment_id' => 'TEST',
            ],
            'customer' => [
                'ip_address' => '127.0.0.1',
            ],
            'payment' => [
                'amount' => 1000,
                'currency' => 'USD',
            ],
            'card' => [
                'pan' => '4242424242424242',
                'year' => 2035,
                'month' => 1,
                'card_holder' => 'John Doe',
                'cvv' => '345'
            ]
        ];

        $response = $gate->send('/v2/payment/card/sale', $data);

        /* Assert response */
        $this->assertSame('success', $response->getStatus());
        $this->assertSame(
            '47d9f273786ff7b62f7be57525385256ab981dfa-9e09daa60ccb2bfb8fe36e0f18bde15a272d9c27-00000001',
            $response->getRequestId()
        );
        $this->assertSame(1, $response->getValue('project_id'));
        $this->assertSame('62486335', $response->getPaymentId());
        $this->assertSame([
            'status' => 'success',
            'request_id' => '47d9f273786ff7b62f7be57525385256ab981dfa-9e09daa60ccb2bfb8fe36e0f18bde15a272d9c27-00000001',
            'project_id' => 1,
            'payment_id' => '62486335',
        ], $response->getRawData());

        /* Assert request */
        $request = $mockClient->getLastRequest();
        $this->assertNotNull($request);

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('https://api.ecommpay.com/v2/payment/card/sale', (string)$request->getUri());
        $this->assertSame('application/json', $request->getHeaderLine('Content-Type'));
        $this->assertSame('application/json', $request->getHeaderLine('Accept'));

        $decoded = json_decode((string)$request->getBody(), true);

        $this->assertArrayHasKey('terminal', $decoded);
        $this->assertArrayHasKey('name', $decoded['terminal']);
        $this->assertSame('sdk_php', $decoded['terminal']['name']);

        $this->assertArrayHasKey('sdk_version', $decoded['terminal']);
        $this->assertIsString($decoded['terminal']['sdk_version']);

        $this->assertArrayHasKey('general', $decoded);
        $this->assertArrayHasKey('signature', $decoded['general']);
    }

    public function testAddSignatureToCorrectPlace(): void
    {
        $mockClient = new MockClient();
        $mockClient->setDefaultResponse(
            new Response(200, ['Content-Type' => 'application/json'], '{"status": "success"}')
        );

        $gate = $this->createApiClient($mockClient);

        // Assert signature added to general
        $gate->send('/v2/payment/card/sale', [
            'general' => [
                'project_id' => 1,
                'payment_id' => 'TEST',
            ]
        ]);

        $request = $mockClient->getLastRequest();
        $this->assertNotNull($request);

        $decoded = json_decode((string)$request->getBody(), true);

        $this->assertArrayHasKey('general', $decoded);
        $this->assertArrayHasKey('signature', $decoded['general']);
        $this->assertIsString($decoded['general']['signature']);

        // Assert signature added to customer
        $gate->send('/v2/payment/card/sale', [
            'customer' => [
                'ip_address' => '127.0.0.1',
            ]
        ]);

        $request = $mockClient->getLastRequest();
        $this->assertNotNull($request);

        $decoded = json_decode((string)$request->getBody(), true);

        $this->assertArrayHasKey('customer', $decoded);
        $this->assertArrayHasKey('signature', $decoded['customer']);
        $this->assertIsString($decoded['customer']['signature']);

        // Assert signature added to root
        $gate->send('/v2/payment/card/sale', [
            'payment' => [
                'amount' => 1000,
            ]
        ]);

        $request = $mockClient->getLastRequest();
        $this->assertNotNull($request);

        $decoded = json_decode((string)$request->getBody(), true);

        $this->assertArrayHasKey('signature', $decoded);
        $this->assertIsString($decoded['signature']);
    }

    public function testCustomBaseUrl(): void
    {
        $mockClient = new MockClient();
        $mockClient->setDefaultResponse(
            new Response(200, ['Content-Type' => 'application/json'], '{"status": "success"}')
        );

        $factory = new HttpFactory();

        $gate = new GateApiClient(
            'test-secret-key',
            [],
            $mockClient,
            $factory,
            $factory
        );

        $gate->setBaseUrl('https://custom.example.com');

        $gate->send('/v2/payment/card/sale', [
            'general' => [
                'project_id' => 1,
                'payment_id' => 'TEST',
            ]
        ]);

        $request = $mockClient->getLastRequest();
        $this->assertNotNull($request);
        $this->assertSame('https://custom.example.com/v2/payment/card/sale', (string)$request->getUri());
    }

    public function testNetworkException(): void
    {
        $mockClient = new MockClient();

        $exception = new HttpNetworkException(
            'Connection timed out',
            $this->createMock(RequestInterface::class)
        );

        $mockClient->addException($exception);

        $gate = $this->createApiClient($mockClient);

        $this->expectException(NetworkException::class);
        $this->expectExceptionMessage('HTTP request failed: Connection timed out');

        $gate->send('/v2/payment/card/sale', ['payment_id' => 'TEST']);
    }

    public function testMalformedJson(): void
    {
        $mockClient = new MockClient();
        $mockClient->setDefaultResponse(
            new Response(200, ['Content-Type' => 'application/json'], '{"status": "success"}')
        );

        $gate = $this->createApiClient($mockClient);

        try {
            $gate->send('/v2/payment/card/sale', ['payment_id' => "\xB1\x31"]);
            $this->fail('Expected InvalidArgumentException was not thrown');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('Unable to encode request body to JSON', $e->getMessage());
            $this->assertInstanceOf(JsonException::class, $e->getPrevious());
        }
    }

    public function testInvalidJsonResponse(): void
    {
        $invalidJson = '{"status": "success}';

        $mockClient = new MockClient();
        $mockClient->addResponse(
            new Response(200, ['Content-Type' => 'application/json'], $invalidJson)
        );

        $gate = $this->createApiClient($mockClient);

        $this->expectException(GateApiException::class);
        $this->expectExceptionMessage("Invalid JSON response (status 200): $invalidJson");

        $gate->send('/v2/payment/card/sale', ['payment_id' => 'TEST']);

        try {
            $gate->send('/v2/payment/card/sale', ['payment_id' => 'TEST']);
            $this->fail('Expected exception was not thrown');
        } catch (GateApiException $e) {
            $this->assertSame(200, $e->getHttpStatusCode());
            $this->assertNull($e->getApiErrorCode());
            $this->assertInstanceOf(JsonException::class, $e->getPrevious());
        }
    }

    /**
     * @dataProvider errorResponseProvider
     */
    public function testErrorResponse(int $httpStatusCode, string $apiErrorCode, string $errorMessage): void
    {
        $mockClient = new MockClient();
        $mockClient->setDefaultResponse(
            new Response(
                $httpStatusCode,
                ['Content-Type' => 'application/json'],
                "{\"status\": \"error\", \"code\": \"$apiErrorCode\", \"message\": \"$errorMessage\"}"
            )
        );

        $gate = $this->createApiClient($mockClient);

        try {
            $gate->send('/v2/payment/card/sale', ['payment_id' => 'TEST']);
            $this->fail('Expected exception was not thrown');
        } catch (GateApiException $e) {
            $this->assertSame($httpStatusCode, $e->getHttpStatusCode());
            $this->assertSame($apiErrorCode, $e->getApiErrorCode());
        }
    }

    public function errorResponseProvider(): array
    {
        return [
            'Data validation error' => [400, '1000', 'Required field not provided'],
            'Access denied' => [403, '2000', 'Access denied'],
            'Invalid data structure or JSON parsing error' => [422, '3000', 'Parsing error'],
            'Server error' => [500, '4000', 'Server error'],
        ];
    }

    public function testSemicolonsRemoved(): void
    {
        $mockClient = new MockClient();
        $mockClient->setDefaultResponse(
            new Response(200, ['Content-Type' => 'application/json'], '{"status": "success"}')
        );

        $factory = new HttpFactory();

        $gate = new GateApiClient(
            'test-secret-key',
            [],
            $mockClient,
            $factory,
            $factory
        );

        $gate->send('/v2/payment/card/sale', [
            'general' => [
                'project_id' => 1,
                'payment_id' => 'TEST',
            ],
            'payment' => [
                ';description' => 'Test payment;',
            ],
            's;end;er' => [
                'first_name' => ';A;l;e;x'
            ]
        ]);

        $request = $mockClient->getLastRequest();
        $this->assertNotNull($request);

        $decoded = json_decode((string)$request->getBody(), true);
        $this->assertSame('Test payment', $decoded['payment']['description'] ?? '');
        $this->assertSame('Alex', $decoded['sender']['first_name'] ?? '');
    }

    private function createApiClient(MockClient $mockClient): GateApiClient
    {
        $factory = new HttpFactory();

        return new GateApiClient(
            'test-secret-key',
            [],
            $mockClient,
            $factory,
            $factory
        );
    }
}
