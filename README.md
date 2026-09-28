# Ecommpay PHP SDK

A PHP SDK for the Ecommpay payment platform. It supports generating [Payment Page](https://developers.ecommpay.com/en/en_PP_about.html) links, 
making requests to the [Gate API](https://developers.ecommpay.com/en/en_Gate_Integration_About.html), and [handling callbacks](https://developers.ecommpay.com/en/en_platform_callbacks.html).

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Quick Start](#quick-start)
- [Usage](#usage)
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

use Ecommpay\Money;
use Ecommpay\PaymentPage\PaymentPage;
use Ecommpay\PaymentPage\Dto\PaymentParams;

$paymentPage = new PaymentPage('YOUR_SECRET_KEY');

$params = new PaymentParams(1, 'YOUR_PAYMENT_ID', Money::fromMajor(10, 'USD'));

$paymentUrl = $paymentPage->generatePaymentUrl($params);

echo $paymentUrl;
```

## Usage

### Initializing the PaymentPage

```php
$paymentPage = new PaymentPage(
    /* Your project's secret key */
    'YOUR_SECRET_KEY',
    
    /* Custom base URL (optional) */
    'https://mydomain.com',
    
    /* 
     * Parameters that should be ignored when generating the signature (optional).
     * By default, the `signature`, `frame_mode` and any parameters starting with an underscore (`_`) are ignored.
     */
    ['custom_param']
);
```

### Setting parameters

```php
use Ecommpay\Money;
use Ecommpay\PaymentPage\PaymentPage;
use Ecommpay\PaymentPage\Dto\PaymentParams;
use Ecommpay\PaymentPage\Dto\CustomerParams;
use Ecommpay\PaymentPage\Dto\BillingParams;

$paymentPage = new PaymentPage('YOUR_SECRET_KEY');

$params = new PaymentParams(1, 'YOUR_PAYMENT_ID', Money::fromMajor(10, 'USD'));

$params->customer = new CustomerParams('customer_112', 'Jane', 'Smith');
$params->billing = new BillingParams('BR1 1AA', 'GB');

$paymentUrl = $paymentPage->generatePaymentUrl($params);
```

### Setting additional parameters

```php
use Ecommpay\Money;
use Ecommpay\PaymentPage\PaymentPage;
use Ecommpay\PaymentPage\Dto\PaymentParams;

$paymentPage = new PaymentPage('YOUR_SECRET_KEY');

$params = new PaymentParams(1, 'YOUR_PAYMENT_ID', Money::fromMajor(10, 'USD'));

// Setting additional parameters that are not defined in the DTO
$params->additionalParams = [
    'uuid' => 'Lm3V9lmykig2d51Z/2Yrnue9+o5GTkVvY/sRDLKAnSS+AagnGCJ1nsPg==',
    'sender_zip' => '50142',
];

$paymentUrl = $paymentPage->generatePaymentUrl($params);
```

### Using components independently

```php
use Ecommpay\AmountConverter;
use Ecommpay\Signer;

// Using classes for working with signature and amounts independently
$signer = new Signer('YOUR_SECRET_KEY');
$amountConverter = new AmountConverter();

$params = [
    'payment_amount' => $amountConverter->toMinor(10, 'USD'),
    'payment_currency' => 'USD'
];

$signature = $signer->sign($params);
$verified = $signer->verify($params, $signature);
```

## Error Handling

The SDK throws exceptions that extend `Ecommpay\Exception\EcommpayException`:

```php
use Ecommpay\Exception\ValidationException;
use Ecommpay\Exception\SerializationException;
use Ecommpay\Exception\EcommpayException;

try {
    $paymentPage->generatePaymentUrl($params);
} catch (ValidationException $e) {
    // parameters are invalid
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