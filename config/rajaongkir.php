<?php

    return [
        'payment' => [
            'base_url' => env('RAJAONGKIR_PAYMENT_BASE_URL'),
            'api_key' => env('RAJAONGKIR_API_KEY'),
            'pay_page_url' => env('RAJAONGKIR_PAY_PAGE_URL', 'https://pay-sandbox.komerce.id'),
        ],

        'shipping' => [
            'base_url' => env('RAJAONGKIR_SHIPPING_BASE_URL'),
            'api_key' => env('RAJAONGKIR_API_KEY'),
        ],

        'callback_api_key' => env('RAJAONGKIR_CALLBACK_API_KEY'),

        'timeout' => env('RAJAONGKIR_TIMEOUT', 30),

        'weight_unit' => env('RAJAONGKIR_WEIGHT_UNIT', 'kg'),   // 'kg' atau 'gram'

        'origin' => [
            'destination_id' => env('STORE_ORIGIN_DESTINATION_ID'),
            'address' => env('STORE_ORIGIN_ADDRESS'),
            'phone' => env('STORE_ORIGIN_PHONE'),
            'email' => env('STORE_ORIGIN_EMAIL'),
            'pin_point' => env('STORE_ORIGIN_PIN_POINT'),
        ],

    ];
