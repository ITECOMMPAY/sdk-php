<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\Gate;

use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\SignatureException;
use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\GateCallbackHandler;
use PHPUnit\Framework\TestCase;

class GateCallbackHandlerTest extends TestCase
{
    private const RAW_CALLBACK = '{"decision":{"message":"T"},"account":{"number":"424242******4242","type":"visa","card_holder":"JOHN DOE","expiry_month":"01","expiry_year":"2029"},"project_id":322101,"payment":{"id":"TEST-1791897855","type":"purchase","status":"success","date":"2026-10-13T13:24:27+0000","method":"card","sum":{"amount":1000,"currency":"USD"},"description":""},"operation":{"id":598,"type":"sale","status":"success","date":"2026-10-13T13:24:27+0000","created_date":"2026-10-13T13:24:18+0000","request_id":"f695ff16de794ff84e491cecd913e959ebd1ed12-0ad3e717d0db39953d318b41514f0a23b6d683ec-00000001","sum_initial":{"amount":1000,"currency":"USD"},"sum_converted":{"amount":863,"currency":"EUR"},"code":"0","message":"Success","eci":"07","provider":{"id":402,"payment_id":"17918978678981","auth_code":"HOSTOZ","endpoint_id":402,"date":"2026-10-13T13:24:27+0000"}},"signature":"TGPrk49voz1vVMW8n6LqH390t+xfaD4lPKQ9k03wDPh3bWgr7iebIMnd5lcgbhB4Jrqlo26k56zMfcs0y+bDcA=="}';
    private const RAW_CALLBACK_INVALID_SIGNATURE = '{"decision":{"message":"T"},"account":{"number":"424242******4242","type":"visa","card_holder":"JOHN DOE","expiry_month":"01","expiry_year":"2029"},"project_id":322101,"payment":{"id":"TEST-1791897855","type":"purchase","status":"success","date":"2026-10-13T13:24:27+0000","method":"card","sum":{"amount":1000,"currency":"USD"},"description":""},"operation":{"id":598,"type":"sale","status":"success","date":"2026-10-13T13:24:27+0000","created_date":"2026-10-13T13:24:18+0000","request_id":"f695ff16de794ff84e491cecd913e959ebd1ed12-0ad3e717d0db39953d318b41514f0a23b6d683ec-00000001","sum_initial":{"amount":1000,"currency":"USD"},"sum_converted":{"amount":863,"currency":"EUR"},"code":"0","message":"Success","eci":"07","provider":{"id":402,"payment_id":"17918978678981","auth_code":"HOSTOZ","endpoint_id":402,"date":"2026-10-13T13:24:27+0000"}},"signature":"CCCrk49voz1vVMW8n6LqH390t+xfaD4lPKQ9k03wDPh3bWgr7iebIMnd5lcgbhB4Jrqlo26k56zMfcs0y+bDcA=="}';
    private const RAW_CALLBACK_MISSING_SIGNATURE = '{"decision":{"message":"T"},"account":{"number":"424242******4242","type":"visa","card_holder":"JOHN DOE","expiry_month":"01","expiry_year":"2029"},"project_id":322101,"payment":{"id":"TEST-1791897855","type":"purchase","status":"success","date":"2026-10-13T13:24:27+0000","method":"card","sum":{"amount":1000,"currency":"USD"},"description":""},"operation":{"id":598,"type":"sale","status":"success","date":"2026-10-13T13:24:27+0000","created_date":"2026-10-13T13:24:18+0000","request_id":"f695ff16de794ff84e491cecd913e959ebd1ed12-0ad3e717d0db39953d318b41514f0a23b6d683ec-00000001","sum_initial":{"amount":1000,"currency":"USD"},"sum_converted":{"amount":863,"currency":"EUR"},"code":"0","message":"Success","eci":"07","provider":{"id":402,"payment_id":"17918978678981","auth_code":"HOSTOZ","endpoint_id":402,"date":"2026-10-13T13:24:27+0000"}}}';

    private function createHandler(): GateCallbackHandler
    {
        return new GateCallbackHandler('123');
    }

    public function testParseRawCallback(): void
    {
        $handler = $this->createHandler();

        $callback = $handler->parseAndVerify(self::RAW_CALLBACK);

        $this->assertSame(json_decode(self::RAW_CALLBACK, true), $callback->getRawData());
    }

    public function testParseArrayCallback(): void
    {
        $handler = $this->createHandler();
        $callbackArray = json_decode(self::RAW_CALLBACK, true);

        $callback = $handler->parseAndVerify($callbackArray);

        $this->assertSame($callbackArray, $callback->getRawData());
    }

    public function testParseRawCallbackWrongSignature(): void
    {
        $handler = new GateCallbackHandler('wrong-secret-key');

        $this->expectException(SignatureException::class);
        $this->expectExceptionMessage('Invalid signature');

        $handler->parseAndVerify(self::RAW_CALLBACK);

        $handler = $this->createHandler();

        $this->expectException(SignatureException::class);
        $this->expectExceptionMessage('Invalid signature');

        $handler->parseAndVerify(self::RAW_CALLBACK_INVALID_SIGNATURE);
    }

    public function testParseRawCallbackMissingSignature(): void
    {
        $handler = $this->createHandler();

        $this->expectException(SignatureException::class);
        $this->expectExceptionMessage('Signature was not found in the provided parameters, or it is not a string');

        $handler->parseAndVerify(self::RAW_CALLBACK_MISSING_SIGNATURE);
    }

    public function testParseRawCallbackInvalidJson(): void
    {
        $handler = $this->createHandler();

        $this->expectException(InvalidArgumentException::class);

        $handler->parseAndVerify('{"key": "value}');
    }

    public function testRunHooksRawCallback(): void
    {
        $handler = $this->createHandler();
        $handler
            ->onPaymentSuccess(function (GateCallback $callback) {
                $this->assertSame(
                    json_decode(self::RAW_CALLBACK, true),
                    $callback->getRawData()
                );
            })
            ->onPaymentDecline(function () {
                $this->fail('onPaymentDecline hook should not have been called');
            });

        $handler->runHooks(self::RAW_CALLBACK);
    }

    public function testRunHooksArrayCallback(): void
    {
        $handler = $this->createHandler();
        $callbackArray = json_decode(self::RAW_CALLBACK, true);

        $handler
            ->onPaymentSuccess(function (GateCallback $callback) use ($callbackArray) {
                $this->assertSame(
                    $callbackArray,
                    $callback->getRawData()
                );
            })
            ->onPaymentDecline(function () {
                $this->fail('onPaymentDecline hook should not have been called');
            });

        $handler->runHooks($callbackArray);
    }

    public function testRunHooksWrongSignatureInConstructor(): void
    {
        $handler = new GateCallbackHandler('wrong-secret-key');
        $handler
            ->onPaymentSuccess(function () {
                $this->fail('onPaymentSuccess hook should not have been called');
            })
            ->onPaymentDecline(function () {
                $this->fail('onPaymentDecline hook should not have been called');
            });

        $this->expectException(SignatureException::class);
        $this->expectExceptionMessage('Invalid signature');

        $handler->runHooks(self::RAW_CALLBACK);
    }

    public function testRunHooksWrongSignatureInCallback(): void
    {
        $handler = $this->createHandler();
        $handler
            ->onPaymentSuccess(function () {
                $this->fail('onPaymentSuccess hook should not have been called');
            })
            ->onPaymentDecline(function () {
                $this->fail('onPaymentDecline hook should not have been called');
            });

        $this->expectException(SignatureException::class);
        $this->expectExceptionMessage('Invalid signature');

        $handler->runHooks(self::RAW_CALLBACK_INVALID_SIGNATURE);
    }

    public function testRunHooksMissingSignature(): void
    {
        $handler = $this->createHandler();
        $handler
            ->onPaymentSuccess(function () {
                $this->fail('onPaymentSuccess hook should not have been called');
            })
            ->onPaymentDecline(function () {
                $this->fail('onPaymentDecline hook should not have been called');
            });

        $this->expectException(SignatureException::class);
        $this->expectExceptionMessage('Signature was not found in the provided parameters, or it is not a string');

        $handler->runHooks(self::RAW_CALLBACK_MISSING_SIGNATURE);
    }

    public function testRunHooksInvalidJson(): void
    {
        $handler = $this->createHandler();
        $handler
            ->onPaymentSuccess(function () {
                $this->fail('onPaymentSuccess hook should not have been called');
            })
            ->onPaymentDecline(function () {
                $this->fail('onPaymentDecline hook should not have been called');
            });

        $this->expectException(InvalidArgumentException::class);

        $handler->runHooks('{"key": "value}');
    }
}
