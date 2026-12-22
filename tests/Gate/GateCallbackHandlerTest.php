<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

namespace Tests\Gate;

use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\SignatureException;
use Ecommpay\Gate\GateCallback;
use Ecommpay\Gate\GateCallbackHandler;
use Ecommpay\Gate\Hook\AccountVerificationDeclineHook;
use Ecommpay\Gate\Hook\AccountVerificationSuccessHook;
use Ecommpay\Gate\Hook\AwaitingCaptureHook;
use Ecommpay\Gate\Hook\AwaitingCustomerHook;
use Ecommpay\Gate\Hook\AwaitingFinalizationHook;
use Ecommpay\Gate\Hook\AwaitingPaymentHook;
use Ecommpay\Gate\Hook\CancelDeclineHook;
use Ecommpay\Gate\Hook\CancelSuccessHook;
use Ecommpay\Gate\Hook\CaptureDeclineHook;
use Ecommpay\Gate\Hook\CaptureSuccessHook;
use Ecommpay\Gate\Hook\ContractRegistrationDeclineHook;
use Ecommpay\Gate\Hook\ContractRegistrationProcessHook;
use Ecommpay\Gate\Hook\ContractRegistrationSuccessHook;
use Ecommpay\Gate\Hook\InvoiceCanceledHook;
use Ecommpay\Gate\Hook\InvoiceExpiredHook;
use Ecommpay\Gate\Hook\InvoiceSentHook;
use Ecommpay\Gate\Hook\OperationFailHook;
use Ecommpay\Gate\Hook\OperationProcessHook;
use Ecommpay\Gate\Hook\PaymentConfirmationDeclineHook;
use Ecommpay\Gate\Hook\PaymentConfirmationProcessHook;
use Ecommpay\Gate\Hook\PaymentConfirmationSuccessHook;
use Ecommpay\Gate\Hook\PaymentDeclineHook;
use Ecommpay\Gate\Hook\PaymentSuccessHook;
use Ecommpay\Gate\Hook\PayoutDeclineHook;
use Ecommpay\Gate\Hook\PayoutReversalDeclineHook;
use Ecommpay\Gate\Hook\PayoutReversalSuccessHook;
use Ecommpay\Gate\Hook\PayoutSuccessHook;
use Ecommpay\Gate\Hook\RecurringCancelDeclineHook;
use Ecommpay\Gate\Hook\RecurringCancelSuccessHook;
use Ecommpay\Gate\Hook\RecurringDeclineHook;
use Ecommpay\Gate\Hook\RecurringRegisterHook;
use Ecommpay\Gate\Hook\RecurringSuccessHook;
use Ecommpay\Gate\Hook\RecurringUpdateDeclineHook;
use Ecommpay\Gate\Hook\RecurringUpdateSuccessHook;
use Ecommpay\Gate\Hook\RefundedHook;
use Ecommpay\Gate\Hook\ShowClarificationPageHook;
use Ecommpay\Gate\Hook\ThreeDsChallengeFlowHook;
use Ecommpay\Gate\Hook\ThreeDsFrictionlessFlowHook;
use Ecommpay\Gate\Hook\TokenHook;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class GateCallbackHandlerTest extends TestCase
{
    private const RAW_CALLBACK = '{"decision":{"message":"T"},"account":{"number":"424242******4242","type":"visa","card_holder":"JOHN DOE","expiry_month":"01","expiry_year":"2029"},"project_id":322101,"payment":{"id":"TEST-1791897855","type":"purchase","status":"success","date":"2026-10-13T13:24:27+0000","method":"card","sum":{"amount":1000,"currency":"USD"},"description":""},"operation":{"id":598,"type":"sale","status":"success","date":"2026-10-13T13:24:27+0000","created_date":"2026-10-13T13:24:18+0000","request_id":"f695ff16de794ff84e491cecd913e959ebd1ed12-0ad3e717d0db39953d318b41514f0a23b6d683ec-00000001","sum_initial":{"amount":1000,"currency":"USD"},"sum_converted":{"amount":863,"currency":"EUR"},"code":"0","message":"Success","eci":"07","provider":{"id":402,"payment_id":"17918978678981","auth_code":"HOSTOZ","endpoint_id":402,"date":"2026-10-13T13:24:27+0000"}},"signature":"TGPrk49voz1vVMW8n6LqH390t+xfaD4lPKQ9k03wDPh3bWgr7iebIMnd5lcgbhB4Jrqlo26k56zMfcs0y+bDcA=="}';
    private const RAW_CALLBACK_INVALID_SIGNATURE = '{"decision":{"message":"T"},"account":{"number":"424242******4242","type":"visa","card_holder":"JOHN DOE","expiry_month":"01","expiry_year":"2029"},"project_id":322101,"payment":{"id":"TEST-1791897855","type":"purchase","status":"success","date":"2026-10-13T13:24:27+0000","method":"card","sum":{"amount":1000,"currency":"USD"},"description":""},"operation":{"id":598,"type":"sale","status":"success","date":"2026-10-13T13:24:27+0000","created_date":"2026-10-13T13:24:18+0000","request_id":"f695ff16de794ff84e491cecd913e959ebd1ed12-0ad3e717d0db39953d318b41514f0a23b6d683ec-00000001","sum_initial":{"amount":1000,"currency":"USD"},"sum_converted":{"amount":863,"currency":"EUR"},"code":"0","message":"Success","eci":"07","provider":{"id":402,"payment_id":"17918978678981","auth_code":"HOSTOZ","endpoint_id":402,"date":"2026-10-13T13:24:27+0000"}},"signature":"CCCrk49voz1vVMW8n6LqH390t+xfaD4lPKQ9k03wDPh3bWgr7iebIMnd5lcgbhB4Jrqlo26k56zMfcs0y+bDcA=="}';
    private const RAW_CALLBACK_MISSING_SIGNATURE = '{"decision":{"message":"T"},"account":{"number":"424242******4242","type":"visa","card_holder":"JOHN DOE","expiry_month":"01","expiry_year":"2029"},"project_id":322101,"payment":{"id":"TEST-1791897855","type":"purchase","status":"success","date":"2026-10-13T13:24:27+0000","method":"card","sum":{"amount":1000,"currency":"USD"},"description":""},"operation":{"id":598,"type":"sale","status":"success","date":"2026-10-13T13:24:27+0000","created_date":"2026-10-13T13:24:18+0000","request_id":"f695ff16de794ff84e491cecd913e959ebd1ed12-0ad3e717d0db39953d318b41514f0a23b6d683ec-00000001","sum_initial":{"amount":1000,"currency":"USD"},"sum_converted":{"amount":863,"currency":"EUR"},"code":"0","message":"Success","eci":"07","provider":{"id":402,"payment_id":"17918978678981","auth_code":"HOSTOZ","endpoint_id":402,"date":"2026-10-13T13:24:27+0000"}}}';
    private const RAW_CALLBACK_SIGNED_WITH_BACKUP_KEY = '{"decision":{"message":"T"},"account":{"number":"424242******4242","type":"visa","card_holder":"JOHN DOE","expiry_month":"01","expiry_year":"2029"},"project_id":322101,"payment":{"id":"TEST-1791897855","type":"purchase","status":"success","date":"2026-10-13T13:24:27+0000","method":"card","sum":{"amount":1000,"currency":"USD"},"description":""},"operation":{"id":598,"type":"sale","status":"success","date":"2026-10-13T13:24:27+0000","created_date":"2026-10-13T13:24:18+0000","request_id":"f695ff16de794ff84e491cecd913e959ebd1ed12-0ad3e717d0db39953d318b41514f0a23b6d683ec-00000001","sum_initial":{"amount":1000,"currency":"USD"},"sum_converted":{"amount":863,"currency":"EUR"},"code":"0","message":"Success","eci":"07","provider":{"id":402,"payment_id":"17918978678981","auth_code":"HOSTOZ","endpoint_id":402,"date":"2026-10-13T13:24:27+0000"}},"signature":"UbOrO5O+6SbQnUk8WuH1OyYxUCv1tDhbAi4gbtEBcOXdXC7ejDmrPiRgwbizEmi4WO6PCHY459JbZm+lO4Fhyw=="}';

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

    public function testParseRawCallbackWithBackupSecretKey(): void
    {
        // First try - without backup secret key
        $handler = new GateCallbackHandler('123');

        try {
            $handler->parseAndVerify(self::RAW_CALLBACK_SIGNED_WITH_BACKUP_KEY);
            $this->fail('Expected SignatureException was not thrown');
        } catch (SignatureException $e) {
            $this->assertEquals('Invalid signature', $e->getMessage());
        }

        // Second try - with backup secret key (should not throw exception)
        $handler = new GateCallbackHandler('123', [], 'backup-123');
        $handler->parseAndVerify(self::RAW_CALLBACK_SIGNED_WITH_BACKUP_KEY);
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

    public function testAddHookOnOperationProcess(): void
    {
        $handler = $this->createHandler();
        $handler->onOperationProcess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(OperationProcessHook::class, $hooks[0]);
    }

    public function testAddHookOnPaymentSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onPaymentSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PaymentSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnPaymentDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onPaymentDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PaymentDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnOperationFail(): void
    {
        $handler = $this->createHandler();
        $handler->onOperationFail(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(OperationFailHook::class, $hooks[0]);
    }

    public function testAddHookOnAwaitingCustomer(): void
    {
        $handler = $this->createHandler();
        $handler->onAwaitingCustomer(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(AwaitingCustomerHook::class, $hooks[0]);
    }

    public function testAddHookOnAwaitingCapture(): void
    {
        $handler = $this->createHandler();
        $handler->onAwaitingCapture(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(AwaitingCaptureHook::class, $hooks[0]);
    }

    public function testAddHookOnRefunded(): void
    {
        $handler = $this->createHandler();
        $handler->onRefunded(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RefundedHook::class, $hooks[0]);
    }

    public function testAddHookOnCaptureDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onCaptureDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(CaptureDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnCaptureSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onCaptureSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(CaptureSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnCancelDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onCancelDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(CancelDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnCancelSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onCancelSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(CancelSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnPayoutSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onPayoutSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PayoutSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnPayoutDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onPayoutDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PayoutDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnPayoutReversalSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onPayoutReversalSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PayoutReversalSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnPayoutReversalDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onPayoutReversalDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PayoutReversalDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnAwaitingPayment(): void
    {
        $handler = $this->createHandler();
        $handler->onAwaitingPayment(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(AwaitingPaymentHook::class, $hooks[0]);
    }

    public function testAddHookOnInvoiceExpired(): void
    {
        $handler = $this->createHandler();
        $handler->onInvoiceExpired(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(InvoiceExpiredHook::class, $hooks[0]);
    }

    public function testAddHookOnInvoiceCanceled(): void
    {
        $handler = $this->createHandler();
        $handler->onInvoiceCanceled(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(InvoiceCanceledHook::class, $hooks[0]);
    }

    public function testAddHookOnInvoiceSent(): void
    {
        $handler = $this->createHandler();
        $handler->onInvoiceSent(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(InvoiceSentHook::class, $hooks[0]);
    }

    public function testAddHookOnAccountVerificationSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onAccountVerificationSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(AccountVerificationSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnAccountVerificationDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onAccountVerificationDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(AccountVerificationDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnRecurringRegister(): void
    {
        $handler = $this->createHandler();
        $handler->onRecurringRegister(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RecurringRegisterHook::class, $hooks[0]);
    }

    public function testAddHookOnRecurringSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onRecurringSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RecurringSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnRecurringDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onRecurringDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RecurringDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnRecurringUpdateSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onRecurringUpdateSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RecurringUpdateSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnRecurringUpdateDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onRecurringUpdateDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RecurringUpdateDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnRecurringCancelSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onRecurringCancelSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RecurringCancelSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnRecurringCancelDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onRecurringCancelDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(RecurringCancelDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnToken(): void
    {
        $handler = $this->createHandler();
        $handler->onToken(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(TokenHook::class, $hooks[0]);
    }

    public function testAddHookOnThreeDsFrictionlessFlow(): void
    {
        $handler = $this->createHandler();
        $handler->onThreeDsFrictionlessFlow(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(ThreeDsFrictionlessFlowHook::class, $hooks[0]);
    }

    public function testAddHookOnThreeDsChallengeFlow(): void
    {
        $handler = $this->createHandler();
        $handler->onThreeDsChallengeFlow(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(ThreeDsChallengeFlowHook::class, $hooks[0]);
    }

    public function testAddHookOnShowClarificationPage(): void
    {
        $handler = $this->createHandler();
        $handler->onShowClarificationPage(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(ShowClarificationPageHook::class, $hooks[0]);
    }

    public function testAddHookOnAwaitingFinalization(): void
    {
        $handler = $this->createHandler();
        $handler->onAwaitingFinalization(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(AwaitingFinalizationHook::class, $hooks[0]);
    }

    public function testAddHookOnContractRegistrationSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onContractRegistrationSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(ContractRegistrationSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnContractRegistrationDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onContractRegistrationDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(ContractRegistrationDeclineHook::class, $hooks[0]);
    }

    public function testAddHookOnContractRegistrationProcess(): void
    {
        $handler = $this->createHandler();
        $handler->onContractRegistrationProcess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(ContractRegistrationProcessHook::class, $hooks[0]);
    }

    public function testAddHookOnPaymentConfirmationProcess(): void
    {
        $handler = $this->createHandler();
        $handler->onPaymentConfirmationProcess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PaymentConfirmationProcessHook::class, $hooks[0]);
    }

    public function testAddHookOnPaymentConfirmationSuccess(): void
    {
        $handler = $this->createHandler();
        $handler->onPaymentConfirmationSuccess(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PaymentConfirmationSuccessHook::class, $hooks[0]);
    }

    public function testAddHookOnPaymentConfirmationDecline(): void
    {
        $handler = $this->createHandler();
        $handler->onPaymentConfirmationDecline(fn () => null);

        $reflection = new ReflectionClass($handler);
        $property = $reflection->getProperty('hooks');
        $property->setAccessible(true);

        $hooks = $property->getValue($handler);

        $this->assertInstanceOf(PaymentConfirmationDeclineHook::class, $hooks[0]);
    }
}
