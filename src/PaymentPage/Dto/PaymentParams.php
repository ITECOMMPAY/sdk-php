<?php

declare(strict_types=1);

namespace Ecommpay\PaymentPage\Dto;

use DateTimeImmutable;
use Ecommpay\Money;

/**
 * This class represents the root DTO for the parameters used to generate a payment page link.
 * It includes both standard scalar parameters and nested objects.
 *
 * The full list of parameters is available at the following link:
 * https://developers.ecommpay.com/en/en_PP_Parameters.html
 */
final class PaymentParams
{
    public const OPERATION_TYPE_SALE = 'sale';
    public const OPERATION_TYPE_AUTH = 'auth';

    public const OPERATION_TYPES = [
        self::OPERATION_TYPE_SALE,
        self::OPERATION_TYPE_AUTH,
    ];

    public const MODE_PURCHASE = 'purchase';
    public const MODE_PAYOUT = 'payout';
    public const MODE_CARD_VERIFY = 'card_verify';
    public const MODE_CARD_TOKENIZE = 'card_tokenize';

    public const MODES = [
        self::MODE_PURCHASE,
        self::MODE_PAYOUT,
        self::MODE_CARD_VERIFY,
        self::MODE_CARD_TOKENIZE,
    ];

    public int $projectId;
    public ?string $paymentId = null;
    public ?Money $money = null;
    public ?string $accountToken = null;
    public ?string $operationType = null;
    public ?string $cssModalWrap = null;
    public ?string $forcePaymentMethod = null;
    public ?string $forcePaymentGroup = null;
    public ?string $languageCode = null;
    public ?string $mode = null;
    public ?string $targetElement = null;
    public ?string $paymentExtraParam = null;
    public ?string $paymentDescription = null;
    public ?string $regionCode = null;
    public ?string $debtAccount = null;
    public ?string $cardHolder = null;
    public ?string $uuid = null;
    public ?string $hide = null;
    public ?int $motoType = null;
    public ?int $styleId = null;
    public ?bool $closeOnMissclick = null;
    public ?bool $forceAcsNewWindow = null;
    public ?bool $allowPartialApproval = null;
    public ?array $bookingInfo = null;
    public ?array $receiptData = null;
    public ?array $purchaseData = null;
    public ?array $paymentMethodsOptions = null;
    public ?array $paymentMerchantRisk = null;
    public ?array $additionalInfo = null;
    public ?array $interfaceType = null;
    public ?array $additionalParams = null;
    public ?DateTimeImmutable $bestBefore = null;
    public ?RecurringParams $recurring = null;
    public ?CustomerParams $customer = null;
    public ?BillingParams $billing = null;
    public ?RedirectParams $redirect = null;
    public ?RecipientParams $recipient = null;
    public ?SenderParams $sender = null;
    public ?MerchantParams $merchant = null;
    public ?AvsParams $avs = null;
    public ?IdentifyDocParams $identifyDoc = null;

    public function __construct(
        int $projectId,
        ?string $paymentId = null,
        ?Money $money = null,
        ?string $accountToken = null,
        ?string $operationType = null,
        ?string $cssModalWrap = null,
        ?string $forcePaymentMethod = null,
        ?string $forcePaymentGroup = null,
        ?string $languageCode = null,
        ?string $mode = null,
        ?string $targetElement = null,
        ?string $paymentExtraParam = null,
        ?string $paymentDescription = null,
        ?string $regionCode = null,
        ?string $debtAccount = null,
        ?string $cardHolder = null,
        ?string $uuid = null,
        ?string $hide = null,
        ?int $motoType = null,
        ?int $styleId = null,
        ?bool $closeOnMissclick = null,
        ?bool $forceAcsNewWindow = null,
        ?bool $allowPartialApproval = null,
        ?array $bookingInfo = null,
        ?array $receiptData = null,
        ?array $purchaseData = null,
        ?array $paymentMethodsOptions = null,
        ?array $paymentMerchantRisk = null,
        ?array $additionalInfo = null,
        ?array $interfaceType = null,
        ?array $additionalParams = null,
        ?DateTimeImmutable $bestBefore = null,
        ?RecurringParams $recurring = null,
        ?CustomerParams $customer = null,
        ?BillingParams $billing = null,
        ?RedirectParams $redirect = null,
        ?RecipientParams $recipient = null,
        ?SenderParams $sender = null,
        ?MerchantParams $merchant = null,
        ?AvsParams $avs = null,
        ?IdentifyDocParams $identifyDoc = null
    ) {
        $this->projectId = $projectId;
        $this->paymentId = $paymentId;
        $this->money = $money;
        $this->accountToken = $accountToken;
        $this->operationType = $operationType;
        $this->cssModalWrap = $cssModalWrap;
        $this->forcePaymentMethod = $forcePaymentMethod;
        $this->forcePaymentGroup = $forcePaymentGroup;
        $this->languageCode = $languageCode;
        $this->mode = $mode;
        $this->targetElement = $targetElement;
        $this->paymentExtraParam = $paymentExtraParam;
        $this->paymentDescription = $paymentDescription;
        $this->regionCode = $regionCode;
        $this->debtAccount = $debtAccount;
        $this->cardHolder = $cardHolder;
        $this->uuid = $uuid;
        $this->hide = $hide;
        $this->motoType = $motoType;
        $this->styleId = $styleId;
        $this->closeOnMissclick = $closeOnMissclick;
        $this->forceAcsNewWindow = $forceAcsNewWindow;
        $this->allowPartialApproval = $allowPartialApproval;
        $this->bookingInfo = $bookingInfo;
        $this->receiptData = $receiptData;
        $this->purchaseData = $purchaseData;
        $this->paymentMethodsOptions = $paymentMethodsOptions;
        $this->paymentMerchantRisk = $paymentMerchantRisk;
        $this->additionalInfo = $additionalInfo;
        $this->interfaceType = $interfaceType;
        $this->additionalParams = $additionalParams;
        $this->bestBefore = $bestBefore;
        $this->recurring = $recurring;
        $this->customer = $customer;
        $this->billing = $billing;
        $this->redirect = $redirect;
        $this->recipient = $recipient;
        $this->sender = $sender;
        $this->merchant = $merchant;
        $this->avs = $avs;
        $this->identifyDoc = $identifyDoc;
    }
}
