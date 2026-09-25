<?php

declare(strict_types=1);

namespace Tests\PaymentPage;

use Ecommpay\PaymentPage\PaymentPageUrlGenerator;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;
use Ecommpay\PaymentPage\Serialization\PaymentPageRequestSerializer;
use Ecommpay\PaymentPage\Validation\PaymentPageRequestValidator;
use Ecommpay\Exception\ValidationException;
use Ecommpay\Exception\SerializationException;
use Ecommpay\Signature;
use PHPUnit\Framework\TestCase;

class PaymentPageUrlGeneratorTest extends TestCase
{
    private function createMocks(): array
    {
        return [
            $this->createMock(Signature::class),
            $this->createMock(PaymentPageRequestValidator::class),
            $this->createMock(PaymentPageRequestSerializer::class),
        ];
    }

    // Happy path
    public function testGenerateReturnsUrlWithSignatureParam(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();

        $request = new PaymentPageRequest(1);

        $validator->expects($this->once())->method('validate')->with($request);
        $serializer
            ->expects($this->once())
            ->method('serialize')
            ->with($request)
            ->willReturn(['project_id' => 1]);

        $signature
            ->expects($this->once())
            ->method('generate')
            ->with(['project_id' => 1])
            ->willReturn('generated-signature-value');

        $generator = new PaymentPageUrlGenerator($signature, null, $validator, $serializer);
        $url = $generator->generate($request);

        $this->assertStringStartsWith('https://paymentpage.ecommpay.com/payment?', $url);
        $this->assertStringContainsString('signature=generated-signature-value', $url);
        $this->assertStringContainsString('project_id=1', $url);
    }

    public function testGenerateCallsValidatorSerializerAndSignatureInCorrectOrder(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();

        $request = new PaymentPageRequest(1);
        $callOrder = [];

        $validator
            ->method('validate')
            ->willReturnCallback(function () use (&$callOrder) {
                $callOrder[] = 'validate';
            });

        $serializer
            ->method('serialize')
            ->willReturnCallback(function () use (&$callOrder) {
                $callOrder[] = 'serialize';
                return ['field' => 'value'];
            });

        $signature
            ->method('generate')
            ->willReturnCallback(function () use (&$callOrder) {
                $callOrder[] = 'signature';
                return 'sig';
            });

        $generator = new PaymentPageUrlGenerator($signature, null, $validator, $serializer);
        $generator->generate($request);

        $this->assertSame(['validate', 'serialize', 'signature'], $callOrder);
    }

    public function testGenerateDoesNotIncludeSignatureKeyWhenCallingSignatureGenerate(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();

        $serializer->method('serialize')->willReturn(['project_id' => 1]);

        $signature
            ->expects($this->once())
            ->method('generate')
            ->with(
                $this->callback(function (array $params) {
                    $this->assertArrayNotHasKey('signature', $params);
                    return true;
                }),
            )
            ->willReturn('sig');

        $generator = new PaymentPageUrlGenerator($signature, null, $validator, $serializer);
        $generator->generate(new PaymentPageRequest(1));
    }

    public function testGenerateUsesDefaultBaseUrlWhenNotProvided(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();
        $serializer->method('serialize')->willReturn([]);
        $signature->method('generate')->willReturn('sig');

        $generator = new PaymentPageUrlGenerator($signature, null, $validator, $serializer);
        $url = $generator->generate(new PaymentPageRequest(1));

        $this->assertStringStartsWith('https://paymentpage.ecommpay.com/payment?', $url);
    }

    public function testGenerateUsesCustomBaseUrlWhenProvided(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();
        $serializer->method('serialize')->willReturn([]);
        $signature->method('generate')->willReturn('sig');

        $generator = new PaymentPageUrlGenerator($signature, 'https://custom.example.com', $validator, $serializer);
        $url = $generator->generate(new PaymentPageRequest(1));

        $this->assertStringStartsWith('https://custom.example.com/payment?', $url);
    }

    public function testGenerateStripsTrailingSlashFromCustomBaseUrl(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();
        $serializer->method('serialize')->willReturn([]);
        $signature->method('generate')->willReturn('sig');

        $generator = new PaymentPageUrlGenerator($signature, 'https://custom.example.com/', $validator, $serializer);
        $url = $generator->generate(new PaymentPageRequest(1));

        $this->assertStringStartsWith('https://custom.example.com/payment?', $url);
        $this->assertStringNotContainsString('.com//payment', $url);
    }

    public function testGenerateThrowsValidationExceptionAndDoesNotCallSerializerOrSignature(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();

        $validator
            ->method('validate')
            ->willThrowException(new ValidationException(['projectId' => ['projectId is required']]));

        $serializer->expects($this->never())->method('serialize');
        $signature->expects($this->never())->method('generate');

        $generator = new PaymentPageUrlGenerator($signature, null, $validator, $serializer);

        $this->expectException(ValidationException::class);
        $generator->generate(new PaymentPageRequest(1));
    }

    public function testGenerateThrowsSerializationExceptionAndDoesNotCallSignature(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();

        $serializer
            ->method('serialize')
            ->willThrowException(new SerializationException('Could not encode field as JSON'));

        $signature->expects($this->never())->method('generate');

        $generator = new PaymentPageUrlGenerator($signature, null, $validator, $serializer);

        $this->expectException(SerializationException::class);
        $generator->generate(new PaymentPageRequest(1));
    }

    public function testGenerateBuildsQueryStringFromAllSerializedParams(): void
    {
        [$signature, $validator, $serializer] = $this->createMocks();

        $serializer->method('serialize')->willReturn([
            'project_id' => 1,
            'payment_amount' => 1000,
            'payment_currency' => 'USD',
        ]);
        $signature->method('generate')->willReturn('abc123');

        $generator = new PaymentPageUrlGenerator($signature, null, $validator, $serializer);
        $url = $generator->generate(new PaymentPageRequest(1));

        $parsedQuery = [];
        parse_str(parse_url($url, PHP_URL_QUERY), $parsedQuery);

        $this->assertSame('1', $parsedQuery['project_id']);
        $this->assertSame('1000', $parsedQuery['payment_amount']);
        $this->assertSame('USD', $parsedQuery['payment_currency']);
        $this->assertSame('abc123', $parsedQuery['signature']);
    }
}
