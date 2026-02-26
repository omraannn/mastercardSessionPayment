<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Merchant credentials & gateway settings
    |--------------------------------------------------------------------------
    |
    | Configure your Mastercard Payment Gateway Service credentials here.
    | Values are pulled from environment variables to keep them out of
    | source control.
    |
    */

    'gateway_base_url'      => env('MPGS_GATEWAY_BASE_URL'),
    'gateway_url'           => env('MPGS_GATEWAY_URL'),
    'pki_base_url'          => env('MPGS_PKI_BASE_URL'),
    'hosted_session_url'    => env('MPGS_HOSTED_SESSION_URL'),
    'debug'                 => env('MPGS_DEBUG', false),
    'version'               => env('MPGS_VERSION', '58'),
    'currency'              => env('MPGS_CURRENCY', 'USD'),
    'merchant_id'           => env('MPGS_MERCHANT_ID'),
    'password'              => env('MPGS_PASSWORD'),
    'api_username'          => env('MPGS_API_USERNAME'),

    /* Optional certificate auth (production) */
    'certificate_path'      => env('MPGS_CERT_PATH'),
    'certificate_verify_peer'=> env('MPGS_VERIFY_PEER', true),
    'certificate_verify_host'=> env('MPGS_VERIFY_HOST', 1),
];
