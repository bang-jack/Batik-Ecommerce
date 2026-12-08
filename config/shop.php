<?php

return [
    'origin' => [
        'destination_id' => (int) env('STORE_ORIGIN_DESTINATION_ID'),
        'pin_point'      => env('STORE_ORIGIN_PIN_POINT'),        // "-7.7956, 110.3695"
    ],
    'default_weight_gram' => (int) env('SHOP_DEFAULT_WEIGHT_GRAM', 500),
];
