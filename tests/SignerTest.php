<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use Ecommpay\Signer;
use Ecommpay\Exception\SignatureException;

class SignerTest extends TestCase
{
    public function testSign(): void
    {
        $signer = new Signer('secret');

        $result = $signer->sign([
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

    public function testSignWithIgnoredParams(): void
    {
        $signer = new Signer('secret', ['ignore_param_1', 'ignore_param_2']);

        $result = $signer->sign([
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
        $signer = new Signer('secret');

        $params = [
            'foo' => 'bar',
        ];

        $params['signature'] = $signer->sign($params);

        $this->assertTrue(
            $signer->verify($params)
        );
    }

    /**
     * @throws SignatureException
     */
    public function testVerifyInvalidSignature(): void
    {
        $signer = new Signer('secret');

        $params = [
            'foo' => 'bar',
        ];

        $params['signature'] = 'foo-bar';

        $this->assertFalse(
            $signer->verify($params)
        );
    }

    public function testVerifyThrowsExceptionWhenSignatureIsMissing(): void
    {
        $this->expectException(SignatureException::class);

        $signer = new Signer('secret');

        $signer->verify([
            'foo' => 'bar',
        ]);
    }

    public function testVerifyThrowsExceptionWhenSignatureNotString(): void
    {
        $this->expectException(SignatureException::class);

        $signer = new Signer('secret');

        $signer->verify([
            'foo' => 'bar',
            'signature' => 123,
        ]);
    }

    /**
     * @throws SignatureException
     */
    public function testVerifyValidSignatureAsMethodParam(): void
    {
        $signer = new Signer('secret');

        $params = [
            'foo' => 'bar',
        ];

        $signature = $signer->sign($params);

        $this->assertTrue(
            $signer->verify($params, $signature)
        );

        $params['signature'] = $signature;

        $this->assertTrue(
            $signer->verify($params)
        );

        $this->assertTrue(
            $signer->verify($params, $signature)
        );
    }
}
