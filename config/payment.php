<?php
return [
    'torobpay' => [
        // only the starting status of the torobpay row in payment_gateways; that row switches it afterwards
        'enabled' => env('TOROBPAY_ENABLED', false),
        'product_cache_seconds' => env('TOROBPAY_PRODUCT_CACHE_SECONDS', 3600),
        'client_id' => env('TOROBPAY_CLIENT_ID'),
        'client_secret' => env('TOROBPAY_CLIENT_SECRET'),
        'username' => env('TOROBPAY_USERNAME'),
        'password' => env('TOROBPAY_PASSWORD'),
    ],
    'zarinpal' => [
        'merchant' => env('ZARINPAL_MERCHANT'),
        'request_address' => env('ZARINPAL_REQUEST_ADDRESS'),
        'verify_address' => env('ZARINPAL_VERIFY_ADDRESS'),
        'start_pay' => env('ZARINPAL_START_PAY')
    ],
    'aqayepardakht' => [
        'merchant' => env('AQAYEPARDAKHT_MERCHANT'),
        'request_address' => env('AQAYEPARDAKHT_ADDRESS'),
        'start_pay' => env('AQAYEPARDAKHT_START_PAY')
    ],
    'bitpay' => [
        'api_key' => env('BITPAY_APIKEY'),
        'address' => env('BITPAY_ADDRESS'),
        'request_address' => env('BITPAY_REQUEST_ADDRESS'),
        'verify_address' => env('BITPAY_VERIFY_ADDRESS'),
    ],
];
