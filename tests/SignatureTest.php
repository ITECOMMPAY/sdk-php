<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Ecommpay\Signature;
use Ecommpay\Exception\SignatureException;

class SignatureTest extends TestCase
{
    public function testGenerateSignature(): void
    {
        $signature = new Signature('secret');

        $result = $signature->generate([
            'customer' => [
                'project_id' => 0,
                'id' => 'sutm_id',
            ],
            'card' => [
                'pan' => '4242424242424242',
                'year' => 2020,
                'month' => 8,
                'card_holder' => 'John Smith',
                'cvv' => '123',
                'save' => true,
            ],
            'frame_mode' => 'popup',
            '_plugin_version' => '1.0',
        ]);

        $this->assertSame(
            'lY0LTSAzpR7zGce5qfYGacOuYlHGWqkMcQlqmjlsDDZI2gVcE1qVeWANnkIR7mdOqRXJnL1kO0lUmkQ0YYLWRg==',
            $result
        );
    }

    public function testGenerateSignatureWithIgnoredParameters(): void
    {
        $signature = new Signature('secret', ['ignore_param_1', 'ignore_param_2']);

        $result = $signature->generate([
            'customer' => [
                'project_id' => 0,
                'id' => 'sutm_id',
            ],
            'card' => [
                'pan' => '4242424242424242',
                'year' => 2020,
                'month' => 8,
                'card_holder' => 'John Smith',
                'cvv' => '123',
                'save' => true,
            ],
            'ignore_param_1' => 'foo',
            'ignore_param_2' => 'bar',
        ]);

        $this->assertSame(
            'lY0LTSAzpR7zGce5qfYGacOuYlHGWqkMcQlqmjlsDDZI2gVcE1qVeWANnkIR7mdOqRXJnL1kO0lUmkQ0YYLWRg==',
            $result
        );
    }

    /**
     * @throws SignatureException
     */
    public function testVerifyValidSignature(): void
    {
        $signature = new Signature('secret');

        $params = [
            'foo' => 'bar',
        ];

        $params['signature'] = $signature->generate($params);

        $this->assertTrue(
            $signature->verify($params)
        );
    }

    /**
     * @throws SignatureException
     */
    public function testVerifyInvalidSignature(): void
    {
        $signature = new Signature('secret');

        $params = [
            'foo' => 'bar',
        ];

        $params['signature'] = 'foo-bar';

        $this->assertFalse(
            $signature->verify($params)
        );
    }

    public function testVerifyThrowsExceptionWhenSignatureIsMissing(): void
    {
        $this->expectException(SignatureException::class);

        $signature = new Signature('secret');

        $signature->verify([
            'foo' => 'bar',
        ]);
    }

    public function testVerifyThrowsExceptionWhenSignatureNotString(): void
    {
        $this->expectException(SignatureException::class);

        $signature = new Signature('secret');

        $signature->verify([
            'foo' => 'bar',
            'signature' => 123,
        ]);
    }

    /**
     * @throws SignatureException
     */
    public function testVerifyValidSignatureAsMethodParam(): void
    {
        $signature = new Signature('secret');

        $params = [
            'foo' => 'bar',
        ];

        $generatedSignature = $signature->generate($params);

        $this->assertTrue(
            $signature->verify($params, $generatedSignature)
        );

        $params['signature'] = $generatedSignature;

        $this->assertTrue(
            $signature->verify($params)
        );

        $this->assertTrue(
            $signature->verify($params, $generatedSignature)
        );
    }
}
