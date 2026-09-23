# Ecommpay PHP SDK

A PHP SDK for the Ecommpay payment platform. It supports generating [Payment Page](https://developers.ecommpay.com/en/en_PP_about.html) links, 
making requests to the [Gate API](https://developers.ecommpay.com/en/en_Gate_Integration_About.html), and [handling callbacks](https://developers.ecommpay.com/en/en_platform_callbacks.html).

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Quick Start](#quick-start)
- [Usage](#usage)
- [Configuration](#configuration)
- [Error Handling](#error-handling)
- [License](#license)

## Requirements

- PHP 7.4 or higher
- Composer 2.x
- Extensions: `ext-json`, `ext-mbstring`

## Installation

```bash
composer require ecommpay/sdk-php
```

## Quick Start

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Ecommpay\Client;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;

$client = new Client('YOUR_SECRET_KEY');

$request = new PaymentPageRequest();
$request->projectId = 1;
$request->paymentCurrency = 'USD';
$request->paymentAmount = $client->amountConverter->toMinor(10, 'USD');
$request->paymentId = 'YOUR_PAYMENT_ID';

$paymentUrl = $client->paymentPage->generatePaymentUrl($request);

echo $paymentUrl;
```

## Usage

### Initializing the Client

```php
use Ecommpay\Client;
use Ecommpay\Config;

// Optional config
$config = new Config();
$config->paymentPageUrl = 'https://mydomain.com';

$client = new Client('YOUR_SECRET_KEY', $config);
```

### Setting recurring parameters

```php
use Ecommpay\Client;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;
use Ecommpay\PaymentPage\Dto\Recurring;

$client = new Client('YOUR_SECRET_KEY');

$request = new PaymentPageRequest();
$request->projectId = 1;
$request->paymentCurrency = 'USD';
$request->paymentAmount = $client->amountConverter->toMinor(10, 'USD');
$request->paymentId = 'YOUR_PAYMENT_ID';

$recurring = new Recurring();
$recurring->register = true;
$recurring->type = Recurring::TYPE_AUTO_PURCHASE;
// set the remaining parameters if needed

$request->recurring = $recurring;

$paymentUrl = $client->paymentPage->generatePaymentUrl($request);
```

### Setting additional parameters

```php
use Ecommpay\Client;
use Ecommpay\PaymentPage\Dto\PaymentPageRequest;

$client = new Client('YOUR_SECRET_KEY');

$request = new PaymentPageRequest();
$request->projectId = 1;
$request->paymentCurrency = 'USD';
$request->paymentAmount = $client->amountConverter->toMinor(10, 'USD');
$request->paymentId = 'YOUR_PAYMENT_ID';

// Setting additional parameters that are not defined in the DTO
$request->additionalParams = [
    'uuid' => 'Lm3V9lmykig2d51Z/2Yrnue9+o5GTkVvY/sRDLKAnSS+AagnGCJ1nsPg==',
    'sender_zip' => '50142',
];

$paymentUrl = $client->paymentPage->generatePaymentUrl($request);
```

### Using components independently

```php
use Ecommpay\AmountConverter;
use Ecommpay\Signature;

// Using classes for working with signature and amounts independently
$signature = new Signature('YOUR_SECRET_KEY');
$amountConverter = new AmountConverter();

$params = [
    'payment_amount' => $amountConverter->toMinor(10, 'USD'),
    'payment_currency' => 'USD'
];

$generated = $signature->generate($params);
$verified = $signature->verify($params, $generated);
```

## Configuration

You can configure some aspects of the SDK using the `Ecommpay\Config` class. All parameters are optional.

| Option                       | Type     | Description                                                                                                                                                               |
|------------------------------|----------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| `paymentPageUrl`             | `string` | Base URL for generating the payment page link, defaults to `https://paymentpage.ecommpay.com`                                                                             |
| `gateUrl`                    | `string` | Base URL for making requests to Gate, defaults to `https://api.ecommpay.com`                                                                                              |
| `signatureIgnoredParameters` | `array`  | Parameters that should be ignored when generating the signature. By default, the `frame_mode` parameter and any parameters starting with an underscore (`_`) are ignored. |
| `currencyExponentsPath`      | `string` | You can specify the path to your own file containing currencies and their exponents. By default, the `/resources/currency-exponents.php` file is used.                    |

## Error Handling

The SDK throws exceptions that extend `Ecommpay\Exception\EcommpayException`:

```php
use Ecommpay\Exception\ValidationException;
use Ecommpay\Exception\SerializationException;
use Ecommpay\Exception\EcommpayException;

try {
    $client->paymentPage->generatePaymentUrl($request);
} catch (ValidationException $e) {
    // request data is invalid
    print_r($e->getErrors());
} catch (SerializationException $e) {
    // error while converting parameters for payment link
} catch (EcommpayException $e) {
    // other SDK errors (see subclasses of EcommpayException for complete list)
    echo $e->getMessage();
}
```

## License

This package is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.