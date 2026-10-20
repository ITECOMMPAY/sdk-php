# Ecommpay PHP SDK

A PHP SDK for the Ecommpay payment platform. It supports generating [Payment Page](https://developers.ecommpay.com/en/en_PP_about.html) links, 
making requests to the [Gate API](https://developers.ecommpay.com/en/en_Gate_Integration_About.html), and [handling callbacks](https://developers.ecommpay.com/en/en_platform_callbacks.html).

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Configuration](#configuration)
- [Error Handling](#error-handling)
- [License](#license)

## Requirements

- PHP 7.4 or higher
- Composer 2.x
- Extensions: `ext-json`, `ext-mbstring`
- A [PSR-18](https://www.php-fig.org/psr/psr-18/) compliant HTTP client (e.g. `guzzlehttp/guzzle`, `symfony/http-client`)

## Installation

```bash
composer require ecommpay/sdk-php
```

If an HTTP client is installed in your project, the SDK will attempt to detect and use it automatically. If no HTTP client is installed, 
you will need to install one to send requests to Gate. Any PSR-compatible HTTP client will work, such as Guzzle.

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
$money = Money::fromMajor(10, 'USD');   // you can also use fromMinor() to set the amount in minor units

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

You can also handle callbacks in a more flexible way. The classes in the `Gate/Enum` namespace contain useful constants that you can use in your checks.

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
$callback = $handler->parse($callbackData);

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

## Configuration

### Payment Page configuration

```php
$paymentPage = new PaymentPage(
    /* [required] Your project secret key */
    'YOUR_SECRET_KEY',
    
    /* [optional] Custom Payment Page base URL */
    'https://mydomain.com',
    
    /* [optional] *Parameters that should be ignored when generating the signature */
    ['custom_param']
);
```

### Gate API configuration

```php
$gate = new GateApiClient(
    /* [required] Your project secret key */
    'YOUR_SECRET_KEY',
    
    /* [optional] Custom Gate API base URL */
    'https://mydomain.com',
    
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
    ['custom_param']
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
    $handler->parse($rawJson);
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

## License

This package is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.