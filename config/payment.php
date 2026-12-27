<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Currency & Payment Method
    |--------------------------------------------------------------------------
    */
    'currency' => env('STORE_CURRENCY', 'EGP'),
    'default_method' => env('DEFAULT_PAYMENT_METHOD', 'cod'),

    /*
    |--------------------------------------------------------------------------
    | Supported Payment Gateways
    |--------------------------------------------------------------------------
    | Each gateway can be toggled and configured via environment variables.
    */
    'methods' => [
        'cod' => [
            'label' => 'Cash on Delivery (الدفع عند الاستلام)',
            'enabled' => (bool) env('PAYMENT_COD_ENABLED', true),
            'fee' => (float) env('PAYMENT_COD_FEE', 0),
        ],
        'stripe' => [
            'label' => 'Credit / Debit Card (Stripe)',
            'enabled' => (bool) env('PAYMENT_STRIPE_ENABLED', false),
            'key' => env('STRIPE_KEY'),
            'secret' => env('STRIPE_SECRET'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        ],
        'paymob' => [
            'label' => 'Paymob (Egypt Cards / Wallets)',
            'enabled' => (bool) env('PAYMENT_PAYMOB_ENABLED', false),
            'api_key' => env('PAYMOB_API_KEY'),
            'integration_id' => env('PAYMOB_INTEGRATION_ID'),
            'iframe_id' => env('PAYMOB_IFRAME_ID'),
            'hmac_secret' => env('PAYMOB_HMAC_SECRET'),
        ],
        'fawry' => [
            'label' => 'Fawry Pay',
            'enabled' => (bool) env('PAYMENT_FAWRY_ENABLED', false),
            'merchant_code' => env('FAWRY_MERCHANT_CODE'),
            'security_key' => env('FAWRY_SECURITY_KEY'),
            'sandbox' => (bool) env('FAWRY_SANDBOX', true),
        ],
    ],
];
