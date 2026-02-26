# MPGS Laravel Package

This package provides a simple Laravel-friendly wrapper around the
[Mastercard Payment Gateway Services (MPGS)](https://developer.mastercard.com/)
REST/NVP API using the example code shipped in the `mpgs-example-php` repository.

It exposes a fluent `Mpgs` facade and service that can be used to perform
transactions, browser or hosted payments, retrieve status, and create checkout
sessions.

## Installation

1. Add the package to your Laravel application's `composer.json` using a path
   repository (or publish it to Packagist).

```json
"repositories": [
    {
        "type": "path",
        "url": "./packages/mpgs-laravel"
    }
],
"require": {
    "omraannn/mpgs-laravel": "*"
}
```

2. Run `composer update omraannn/mpgs-laravel`.

3. Publish configuration:

```bash
php artisan vendor:publish --provider="Omraannn\Mpgs\MpgsServiceProvider" --tag=config
```

4. Set your MPGS credentials in `.env`:

```
MPGS_GATEWAY_BASE_URL=https://gateway.example.com
MPGS_GATEWAY_URL=https://gateway.example.com/api/rest
MPGS_PKI_BASE_URL=https://pci.example.com
MPGS_HOSTED_SESSION_URL=https://hosted.example.com/hosted-session
MPGS_VERSION=58
MPGS_MERCHANT_ID=your_id
MPGS_PASSWORD=your_password
MPGS_API_USERNAME=your_username
MPGS_CURRENCY=USD

# optional certificate auth
MPGS_CERT_PATH=/path/to/cert.pem
MPGS_VERIFY_PEER=true
MPGS_VERIFY_HOST=1
```

## Usage

You may use the facade anywhere in your application or inject
`\Omraannn\Mpgs\Gateway` in your constructors.

```php
use Mpgs;

// normal REST transaction
$response = Mpgs::postTransaction([
    'apiOperation' => 'PAY',
    'orderId'      => '12345',
    'transactionId'=> 'abcde',
    'transaction'  => [
        'amount'   => '10.00',
        'currency' => 'USD',
    ],
    'sourceOfFunds' => [
        'type' => 'CARD',
        'provided' => [
            'card' => [
                'number' => '4111111111111111',
                'expiry' => [ 'month' => '12', 'year' => '2030' ],
                'cvv'    => '123',
            ],
        ],
    ],
]);

// redirect url for browser payment
$url = Mpgs::postBrowserTransaction([...]);

// parse a returned hosted response
$data = Mpgs::getHostedTransaction(request()->all());

// create a hosted checkout session
$session = Mpgs::getCheckOutSession([
    'apiOperation' => 'CREATE_CHECKOUT_SESSION',
    'orderId'      => '5678',
    'currency'     => 'EUR',
]);

```

## Extending & Testing

You can extend the package by adding additional helpers or wrapping the raw
JSON requests/ responses in Laravel resources. Unit tests (PHPUnit) should be
placed under `tests/` and can use HTTP mocks such as `mockery/http`.

---

This code is derived from the sample application included in the original
mpgs-example repository.  It is released under the MIT license; see LICENSE
for details.
