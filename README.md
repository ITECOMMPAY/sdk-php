# Ecommpay PHP SDK

[![Latest Version](https://img.shields.io/packagist/v/ecommpay/sdk-php)](https://packagist.org/packages/ecommpay/sdk-php)
[![PHP Version](https://img.shields.io/packagist/php-v/ecommpay/sdk-php)](https://packagist.org/packages/ecommpay/sdk-php)
[![License](https://img.shields.io/packagist/l/ecommpay/sdk-php)](LICENSE)
[![Tests](https://github.com/ITECOMMPAY/sdk-php/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/ITECOMMPAY/sdk-php/actions/workflows/ci.yml)
[![codecov](https://codecov.io/gh/ITECOMMPAY/sdk-php/graph/badge.svg?token=PYPPONCVHL)](https://codecov.io/gh/ITECOMMPAY/sdk-php)

A PHP SDK for the Ecommpay payment platform. It supports generating [Payment Page](https://developers.ecommpay.com/en/en_PP_about.html) links, 
making requests to the [Gate API](https://developers.ecommpay.com/en/en_Gate_Integration_About.html), and [handling callbacks](https://developers.ecommpay.com/en/en_platform_callbacks.html).

## Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Hooks List](#hooks-list)
- [Configuration](#configuration)
- [Error Handling](#error-handling)
- [Testing integration](#testing-integration)
- [Support](#support)
- [Security](#security)
- [License](#license)

## Features

| Task                                          | API                                                  | Section                              |
|-----------------------------------------------|------------------------------------------------------|--------------------------------------|
| Generate a Payment Page URL                   | `PaymentPage::generatePaymentUrl()`                  | [→](#generating-payment-page-url)    |
| Send a request to the Gate API                | `GateApiClient::send()`                              | [→](#sending-request-to-gate)        |
| Run your code on a callback event             | `GateCallbackHandler::on*(), runHooks()`             | [→](#handling-callbacks-using-hooks) |
| Read data from a callback                     | `GateCallbackHandler::parseAndVerify(), GateCallback::get*()` | [→](#custom-callback-handling)       |
| Sign and verify arbitrary data                | `Signer::sign(), Signer::verify()`                   | [→](#using-components-independently) |
| Convert amounts between minor and major units | `AmountConverter, Money`                             | [→](#using-components-independently) |

## Requirements

- PHP 7.4 or higher
- Composer 2.x
- Extensions: `ext-json`, `ext-mbstring`
- A [PSR-18](https://www.php-fig.org/psr/psr-18/) compliant HTTP client (e.g. `guzzlehttp/guzzle`, `symfony/http-client`)

## Installation

Install the SDK using Composer:

```bash
composer require ecommpay/sdk-php
```

### HTTP Client

The SDK automatically detects and uses an installed PSR-18 compatible HTTP client. 

If none is available, an HTTP client will be installed automatically when you install the SDK. 

By default, Symfony HTTP Client may be installed. 
If you prefer to use a different HTTP client, such as Guzzle, install it manually beforehand:

```bash
composer require guzzlehttp/guzzle
```

## Usage

The examples below are written for the minimum supported PHP version - 7.4. If you're using PHP 8, consider using named arguments to improve code readability.

### Generating Payment Page URL

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Ecommpay\Money;
use Ecommpay\PaymentPage\PaymentPage;
use Ecommpay\PaymentPage\Dto\PaymentParams;

$paymentPage = new PaymentPage('YOUR_SECRET_KEY');

$projectId = 1;
$paymentId = 'YOUR_PAYMENT_ID';
$money = Money::fromMajor(10, 'USD');   // you can also use fromMinor()

$params = new PaymentParams($projectId, $paymentId, $money);

$paymentUrl = $paymentPage->generatePaymentUrl($params);

echo $paymentUrl;
```

### Setting additional parameters

Most Payment Page parameters have dedicated DTO classes. If you need to set a parameter that isn't available in any DTO, use the `additionalParams` array.

```php
// Setting customer and billing parameters
$params->customer = new CustomerParams('customer_112', 'Jane', 'Smith');
$params->billing = new BillingParams('BR1 1AA', 'GB', 'Greater London', 'DOR');

// Setting additional parameters that are not defined in the DTO
$params->additionalParams = [
    'param1' => 'value1',
    'param2' => 'value2',
];
```

---

### Sending request to Gate

Make requests to the Gate API by passing an arbitrary array of parameters. Refer to the [documentation](https://api-developers.ecommpay.com/) to learn which parameters are supported.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Ecommpay\Gate\GateApiClient;
use Ecommpay\AmountConverter;

$gate = new GateApiClient('YOUR_SECRET_KEY');

$currency = 'USD';
$amount = (new AmountConverter())->toMinor(10, $currency);

$data = [
    'general' => [
        'project_id' => 1,
        'payment_id' => 'YOUR_PAYMENT_ID'
    ],
    'customer' => [
        'ip_address' => '127.0.0.1',
    ],
    'payment' => [
        'amount' => $amount,
        'currency' => $currency,
    ],
    'card' => [
        'pan' => '4314220000000056',
        'year' => 2035,
        'month' => 1,
        'card_holder' => 'John Doe',
        'cvv' => '123'
    ]
];

$response = $gate->send('/v2/payment/card/sale', $data);

echo $response->getStatus();
```

---

### Handling callbacks using hooks

You can define your own functions (hooks) to be called when specific events occur.

First, you need to register your hooks with `on*` methods. You can register any PHP callable. 
Then, call `runHooks()`, passing either a JSON string containing the callback or an array.

See the [full list of hooks](#hooks-list).

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Ecommpay\Gate\GateCallbackHandler;
use Ecommpay\Gate\GateCallback;

$handler = new GateCallbackHandler('YOUR_SECRET_KEY');

$handler
    ->onPaymentSuccess(function (GateCallback $callback) {
        echo $callback->getPaymentStatus();
    })
    ->onPaymentDecline(function (GateCallback $callback) {
        echo $callback->getPaymentStatus();
    });
    
// Raw JSON from POST body
$callbackData = file_get_contents('php://input');

// Signature will be verified before the hooks run
$handler->runHooks($callbackData);
```

### Custom callback handling

You can also handle callbacks in a more flexible way. The classes in the `Ecommpay\Gate\Enum` namespace contain useful constants that you can use in your checks.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Ecommpay\Gate\GateCallbackHandler;
use Ecommpay\Gate\Enum\OperationType;
use Ecommpay\Gate\Enum\PaymentStatus;

$handler = new GateCallbackHandler('YOUR_SECRET_KEY');

// Raw JSON from POST body
$callbackData = file_get_contents('php://input');

// Parse a callback and verify signature
$callback = $handler->parseAndVerify($callbackData);

// Do whatever you need with the callback
if (
    $callback->getOperationType() === OperationType::SALE && 
    $callback->getPaymentStatus() === PaymentStatus::SUCCESS
) {
    print_r($callback->getRawData());   
}
```

---

### Using components independently

You can use classes for working with signature and amounts independently.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

$signer = new Ecommpay\Signer('YOUR_SECRET_KEY');
$amountConverter = new Ecommpay\AmountConverter();

$params = [
    'payment_amount' => $amountConverter->toMinor(10, 'USD'),
    'payment_currency' => 'USD'
];

$signature = $signer->sign($params);
$verified = $signer->verify($params, $signature);
```

---

## Hooks list

A hook runs only when the callback matches every condition in the "Fires when"
column. If a field listed there is missing from the callback, the hook does not run.

One callback can trigger several hooks — for example, a successful payment with
recurring registration triggers both `onPaymentSuccess` and `onRecurringRegister`.
Hooks run in the order they were registered.

The values in the "Fires when" column correspond to the constants of the
`OperationType`, `OperationStatus` and `PaymentStatus` classes from the
`Ecommpay\Gate\Enum` namespace.

### Payment

| Method            | Event            | Fires when                                             |
|-------------------|------------------|--------------------------------------------------------|
| onPaymentSuccess  | Payment completed| operation.type = SALE or AUTH; payment.status = SUCCESS        |
| onPaymentDecline  | Payment declined | operation.type = SALE or AUTH; payment.status = DECLINE|

### Any operation

| Method            | Event                                                             | Fires when                                                                                       |
|-------------------|-------------------------------------------------------------------|--------------------------------------------------------------------------------------------------|
| onOperationProcess| Operation is being processed                                      | operation.status = any status except SUCCESS, DECLINE, EXTERNAL_ERROR, INTERNAL_ERROR, EXPIRED    |
| onOperationFail   | Operation failed: declined, ended with an error, or expired       | operation.status = DECLINE, EXTERNAL_ERROR, INTERNAL_ERROR, or EXPIRED                            |


### Customer action required

| Method                    | Event                                                                        | Fires when                                              |
|---------------------------|------------------------------------------------------------------------------|---------------------------------------------------------|
| onAwaitingCustomer        | Customer action required, for example retrying the payment                    | operation.status = AWAITING_CUSTOMER_ACTION             |
| onShowClarificationPage   | Additional customer input required (clarification)                            | operation.status = AWAITING_CLARIFICATION               |
| onThreeDsFrictionlessFlow | 3-D Secure authentication without customer interaction: load a hidden iframe  | Callback contains the threeds2.iframe object            |
| onThreeDsChallengeFlow    | Redirect the customer to the issuer authentication page (ACS)                 | Callback contains the threeds2.redirect or acs object   |


### Two-stage payments

| Method           | Event                                                 | Fires when                                              |
|------------------|-------------------------------------------------------|---------------------------------------------------------|
| onAwaitingCapture| Funds are on hold; capture or cancel is expected      | operation.type = AUTH; operation.status = SUCCESS       |
| onCaptureSuccess | Held funds captured                                   | operation.type = CAPTURE; operation.status = SUCCESS    |
| onCaptureDecline | Capture declined                                      | operation.type = CAPTURE; operation.status = DECLINE    |
| onCancelSuccess  | Hold cancelled                                        | operation.type = CANCEL; operation.status = SUCCESS     |
| onCancelDecline  | Hold cancellation declined                            | operation.type = CANCEL; operation.status = DECLINE     |


### Refunds

| Method       | Event              | Fires when                                                                  |
|--------------|--------------------|-----------------------------------------------------------------------------|
| onRefunded   | Refund completed   | operation.type = REFUND, REVERSAL or REFUND_REVERSE; operation.status = SUCCESS |


### Payouts

| Method                  | Event                      | Fires when                                              |
|-------------------------|----------------------------|---------------------------------------------------------|
| onPayoutSuccess         | Payout completed           | operation.type = PAYOUT; operation.status = SUCCESS     |
| onPayoutDecline         | Payout declined            | operation.type = PAYOUT; operation.status = DECLINE     |
| onPayoutReversalSuccess | Payout reversed            | operation.type = PAYOUT_REVERSAL; operation.status = SUCCESS |
| onPayoutReversalDecline | Payout reversal declined   | operation.type = PAYOUT_REVERSAL; operation.status = DECLINE |


### Recurring payments

| Method                    | Event                              | Fires when                                                                    |
|---------------------------|------------------------------------|-------------------------------------------------------------------------------|
| onRecurringRegister       | Recurring payments registered      | operation.type = SALE or AUTH; operation.status = SUCCESS; callback contains recurring.id |
| onRecurringSuccess        | Recurring payment completed        | operation.type = RECURRING; operation.status = SUCCESS                        |
| onRecurringDecline        | Recurring payment declined         | operation.type = RECURRING; operation.status = DECLINE                        |
| onRecurringUpdateSuccess  | Recurring payment details updated  | operation.type = RECURRING_UPDATE; operation.status = SUCCESS                 |
| onRecurringUpdateDecline  | Recurring payment update declined  | operation.type = RECURRING_UPDATE; operation.status = DECLINE                 |
| onRecurringCancelSuccess  | Recurring payments cancelled       | operation.type = RECURRING_CANCEL; operation.status = SUCCESS                 |
| onRecurringCancelDecline  | Recurring payment cancellation declined | operation.type = RECURRING_CANCEL; operation.status = DECLINE            |


### Account verification and tokens

| Method                        | Event                                            | Fires when                                                      |
|-------------------------------|--------------------------------------------------|-----------------------------------------------------------------|
| onAccountVerificationSuccess  | Payment instrument verified                      | operation.type = ACCOUNT_VERIFICATION; operation.status = SUCCESS |
| onAccountVerificationDecline  | Payment instrument verification declined         | operation.type = ACCOUNT_VERIFICATION; operation.status = DECLINE |
| onToken                       | Payment instrument token created or deleted      | request.action = tokenize                                       |


### Invoices

| Method           | Event                                        | Fires when                                                 |
|------------------|----------------------------------------------|------------------------------------------------------------|
| onAwaitingPayment| Invoice created and awaiting payment         | operation.type = INVOICE; operation.status = AWAITING_PAYMENT |
| onInvoiceSent    | Invoice payment link sent to the customer     | operation.type = INVOICE; operation.status = INVOICE_SENT   |
| onInvoiceExpired | Invoice expired                              | operation.type = INVOICE; operation.status = EXPIRED        |
| onInvoiceCanceled| Invoice cancelled by the merchant            | operation.type = INVOICE; operation.status = INVOICE_CANCELLED |


### Alternative payment methods

| Method                          | Event                                                                                                  | Fires when                                                                      |
|---------------------------------|--------------------------------------------------------------------------------------------------------|---------------------------------------------------------------------------------|
| onAwaitingFinalization          | Operation accepted and awaiting the final result from the payment system (for example, Direct Debit or Klarna) | payment.status = AWAITING_FINALIZATION                                  |
| onContractRegistrationProcess   | Direct Debit contract is being registered                                                              | operation.type = CONTRACT_REGISTRATION; operation.status = PROCESSING           |
| onContractRegistrationSuccess   | Direct Debit contract registered                                                                       | operation.type = CONTRACT_REGISTRATION; operation.status = SUCCESS              |
| onContractRegistrationDecline   | Direct Debit contract registration declined                                                            | operation.type = CONTRACT_REGISTRATION; operation.status = DECLINE              |
| onPaymentConfirmationProcess    | Open Banking payment awaiting confirmation of funds received                                           | operation.type = PAYMENT_CONFIRMATION; operation.status = any status except SUCCESS and DECLINE |
| onPaymentConfirmationSuccess    | Open Banking payment confirmed                                                                         | operation.type = PAYMENT_CONFIRMATION; operation.status = SUCCESS               |
| onPaymentConfirmationDecline    | Open Banking payment declined or not confirmed in time                                                 | operation.type = PAYMENT_CONFIRMATION; operation.status = DECLINE               |

---

## Configuration

### Payment Page configuration

```php
$paymentPage = new PaymentPage(
    /* [required] Your project secret key */
    'YOUR_SECRET_KEY',
    
    /* [optional] *Parameters that should be ignored when generating the signature */
    ['custom_param']
);
```

### Gate API configuration

```php
$gate = new GateApiClient(
    /* [required] Your project secret key */
    'YOUR_SECRET_KEY',
    
    /* [optional] *Parameters that should be ignored when generating the signature */
    ['custom_param'],
    
    /* [optional] PSR-compatible HTTP client. If not provided, the http client will be automatically auto-discovered. */
    $httpClient,
    
    /* [optional] Request factory. If not provided, the factory will be automatically auto-discovered. */
    $requestFactory,
    
    /* [optional] Stream factory. If not provided, the factory will be automatically auto-discovered. */
    $streamFactory
);
```

### Callback Handler configuration

```php
$handler = new GateCallbackHandler(
    /* [required] Your project secret key */
    'YOUR_SECRET_KEY',
    
    /* [optional] *Parameters that should be ignored when verifying the signature */
    ['custom_param'],
    
    /* [optional] If specified, it will be used to verify the signature if verification with the main key fails */
    'BACKUP_SECRET_KEY'
);
```

\* By default, the `signature`, `frame_mode` and any parameters starting with an underscore (`_`) are ignored.

---

## Error Handling

The SDK throws exceptions that extend `Ecommpay\Exception\EcommpayException`.

### Handle Payment Page errors

```php
use Ecommpay\Exception\ValidationException;
use Ecommpay\Exception\SerializationException;
use Ecommpay\Exception\EcommpayException;

try {
    $paymentPage->generatePaymentUrl($params);
} catch (ValidationException $e) {
    // Parameters are invalid
    print_r($e->getErrors());
} catch (SerializationException $e) {
    // Error while converting parameters for payment URL
} catch (EcommpayException $e) {
    // Other SDK errors (see subclasses of EcommpayException for complete list)
    echo $e->getMessage();
}
```

### Handle Gate API errors

```php
use Ecommpay\Exception\GateApiException;
use Ecommpay\Exception\NetworkException;
use Ecommpay\Exception\EcommpayException;

try {
    $gate->send('/v2/payment/card/sale', $data);
} catch (GateApiException $e) {
    // Gate API returned an error
    printf(
        'Message: %s. Error Code: %s. HTTP Code: %u',
        $e->getMessage(),
        $e->getApiErrorCode(),
        $e->getHttpStatusCode()
    );
} catch (NetworkException $e) {
    // A network error occurred
    echo 'Network Error: ' . $e->getMessage();
} catch (EcommpayException $e) {
    // Other SDK errors
    echo $e->getMessage();
}
```

### Handle callback errors

```php
use Ecommpay\Exception\InvalidArgumentException;
use Ecommpay\Exception\SignatureException;
use Ecommpay\Exception\EcommpayException;

try {
    $handler->runHooks($rawJson);
    // or
    $handler->parseAndVerify($rawJson);
} catch (InvalidArgumentException $e) {
    // Failed to decode callback JSON
} catch (SignatureException $e) {
    // Missing or invalid callback signature
} catch (EcommpayException $e) {
    // Other SDK errors
    echo $e->getMessage();
}
```

---

## Testing Integration

Use the test project identifier and secret key issued by Ecommpay, along with test
payment data: test card numbers for card payments and test attributes for other
payment methods, if their testing has been agreed for your test project.
See [Testing](https://developers.ecommpay.com/en/en_pm_testing.html).

## Support

- Questions about integration and the platform: Ecommpay technical support at [support@ecommpay.com](mailto:support@ecommpay.com)
- Bugs and feature requests: [GitHub Issues](https://github.com/ITECOMMPAY/sdk-php/issues).

## Security

If you discover a security vulnerability, please report it through our [contact form](https://ecommpay.com/compliance/responsible-disclosure/). Please do not report security vulnerabilities through public GitHub Issues.

## License

This package is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.