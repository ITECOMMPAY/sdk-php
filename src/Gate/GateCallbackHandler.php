<?php

declare(strict_types=1);

namespace Ecommpay\Gate;

use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\SignatureException;
use Ecommpay\Gate\Hook\AbstractHook;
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
use Ecommpay\Signer;
use JsonException;

final class GateCallbackHandler
{
    /**
     * @var AbstractHook[]
     */
    private array $hooks = [];

    private string $secretKey;
    private array $signatureIgnoredParams;
    private string $backupSecretKey;

    public function __construct(
        string $secretKey,
        array $signatureIgnoredParams = [],
        string $backupSecretKey = ''
    ) {
        $this->secretKey = $secretKey;
        $this->signatureIgnoredParams = $signatureIgnoredParams;
        $this->backupSecretKey = $backupSecretKey;
    }

    /**
     * Parses a callback array or JSON string and verifies the signature
     *
     * @param string|array $data
     * @throws InvalidArgumentException
     * @throws SignatureException
     */
    public function parseAndVerify($data): GateCallback
    {
        if (is_string($data)) {
            try {
                $data = json_decode($data, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                throw new InvalidArgumentException('Failed to decode callback JSON: ' . $e->getMessage(), 0, $e);
            }
        }

        $signer = new Signer($this->secretKey, $this->signatureIgnoredParams);
        $valid = $signer->verify($data);

        if (!$valid && $this->backupSecretKey !== '') {
            $signer = new Signer($this->backupSecretKey, $this->signatureIgnoredParams);
            $valid = $signer->verify($data);
        }

        if (!$valid) {
            throw new SignatureException('Invalid signature');
        }

        return new GateCallback($data);
    }

    /**
     * Runs hooks that can be registered via `on*` methods
     *
     * @param string|array $data
     * @throws InvalidArgumentException
     * @throws SignatureException
     */
    public function runHooks($data): void
    {
        $callback = $this->parseAndVerify($data);

        foreach ($this->hooks as $hook) {
            if ($hook->isApplicable($callback)) {
                $hook->run($callback);
            }
        }
    }

    public function onOperationProcess(callable $callable): self
    {
        $this->hooks[] = new OperationProcessHook($callable);
        return $this;
    }

    public function onPaymentSuccess(callable $callable): self
    {
        $this->hooks[] = new PaymentSuccessHook($callable);
        return $this;
    }

    public function onPaymentDecline(callable $callable): self
    {
        $this->hooks[] = new PaymentDeclineHook($callable);
        return $this;
    }

    public function onOperationFail(callable $callable): self
    {
        $this->hooks[] = new OperationFailHook($callable);
        return $this;
    }

    public function onAwaitingCustomer(callable $callable): self
    {
        $this->hooks[] = new AwaitingCustomerHook($callable);
        return $this;
    }

    public function onAwaitingCapture(callable $callable): self
    {
        $this->hooks[] = new AwaitingCaptureHook($callable);
        return $this;
    }

    public function onRefunded(callable $callable): self
    {
        $this->hooks[] = new RefundedHook($callable);
        return $this;
    }

    public function onCaptureDecline(callable $callable): self
    {
        $this->hooks[] = new CaptureDeclineHook($callable);
        return $this;
    }

    public function onCaptureSuccess(callable $callable): self
    {
        $this->hooks[] = new CaptureSuccessHook($callable);
        return $this;
    }

    public function onCancelDecline(callable $callable): self
    {
        $this->hooks[] = new CancelDeclineHook($callable);
        return $this;
    }

    public function onCancelSuccess(callable $callable): self
    {
        $this->hooks[] = new CancelSuccessHook($callable);
        return $this;
    }

    public function onPayoutSuccess(callable $callable): self
    {
        $this->hooks[] = new PayoutSuccessHook($callable);
        return $this;
    }

    public function onPayoutDecline(callable $callable): self
    {
        $this->hooks[] = new PayoutDeclineHook($callable);
        return $this;
    }

    public function onPayoutReversalSuccess(callable $callable): self
    {
        $this->hooks[] = new PayoutReversalSuccessHook($callable);
        return $this;
    }

    public function onPayoutReversalDecline(callable $callable): self
    {
        $this->hooks[] = new PayoutReversalDeclineHook($callable);
        return $this;
    }

    public function onAwaitingPayment(callable $callable): self
    {
        $this->hooks[] = new AwaitingPaymentHook($callable);
        return $this;
    }

    public function onInvoiceExpired(callable $callable): self
    {
        $this->hooks[] = new InvoiceExpiredHook($callable);
        return $this;
    }

    public function onInvoiceCanceled(callable $callable): self
    {
        $this->hooks[] = new InvoiceCanceledHook($callable);
        return $this;
    }

    public function onInvoiceSent(callable $callable): self
    {
        $this->hooks[] = new InvoiceSentHook($callable);
        return $this;
    }

    public function onAccountVerificationSuccess(callable $callable): self
    {
        $this->hooks[] = new AccountVerificationSuccessHook($callable);
        return $this;
    }

    public function onAccountVerificationDecline(callable $callable): self
    {
        $this->hooks[] = new AccountVerificationDeclineHook($callable);
        return $this;
    }

    public function onRecurringRegister(callable $callable): self
    {
        $this->hooks[] = new RecurringRegisterHook($callable);
        return $this;
    }

    public function onRecurringSuccess(callable $callable): self
    {
        $this->hooks[] = new RecurringSuccessHook($callable);
        return $this;
    }

    public function onRecurringDecline(callable $callable): self
    {
        $this->hooks[] = new RecurringDeclineHook($callable);
        return $this;
    }

    public function onRecurringUpdateSuccess(callable $callable): self
    {
        $this->hooks[] = new RecurringUpdateSuccessHook($callable);
        return $this;
    }

    public function onRecurringUpdateDecline(callable $callable): self
    {
        $this->hooks[] = new RecurringUpdateDeclineHook($callable);
        return $this;
    }

    public function onRecurringCancelSuccess(callable $callable): self
    {
        $this->hooks[] = new RecurringCancelSuccessHook($callable);
        return $this;
    }

    public function onRecurringCancelDecline(callable $callable): self
    {
        $this->hooks[] = new RecurringCancelDeclineHook($callable);
        return $this;
    }

    public function onToken(callable $callable): self
    {
        $this->hooks[] = new TokenHook($callable);
        return $this;
    }

    public function onThreeDsFrictionlessFlow(callable $callable): self
    {
        $this->hooks[] = new ThreeDsFrictionlessFlowHook($callable);
        return $this;
    }

    public function onThreeDsChallengeFlow(callable $callable): self
    {
        $this->hooks[] = new ThreeDsChallengeFlowHook($callable);
        return $this;
    }

    public function onShowClarificationPage(callable $callable): self
    {
        $this->hooks[] = new ShowClarificationPageHook($callable);
        return $this;
    }

    public function onAwaitingFinalization(callable $callable): self
    {
        $this->hooks[] = new AwaitingFinalizationHook($callable);
        return $this;
    }

    public function onContractRegistrationSuccess(callable $callable): self
    {
        $this->hooks[] = new ContractRegistrationSuccessHook($callable);
        return $this;
    }

    public function onContractRegistrationDecline(callable $callable): self
    {
        $this->hooks[] = new ContractRegistrationDeclineHook($callable);
        return $this;
    }

    public function onContractRegistrationProcess(callable $callable): self
    {
        $this->hooks[] = new ContractRegistrationProcessHook($callable);
        return $this;
    }

    public function onPaymentConfirmationProcess(callable $callable): self
    {
        $this->hooks[] = new PaymentConfirmationProcessHook($callable);
        return $this;
    }

    public function onPaymentConfirmationSuccess(callable $callable): self
    {
        $this->hooks[] = new PaymentConfirmationSuccessHook($callable);
        return $this;
    }

    public function onPaymentConfirmationDecline(callable $callable): self
    {
        $this->hooks[] = new PaymentConfirmationDeclineHook($callable);
        return $this;
    }
}
