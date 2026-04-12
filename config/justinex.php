<?php

return [
    'admin_btc_wallet'        => env('ADMIN_BTC_WALLET', ''),
    'platform_fee_percent'    => (int) env('ADMIN_PLATFORM_FEE_PERCENT', 10),
    'store_monthly_fee'       => (float) env('STORE_MONTHLY_FEE', 2.50),
    'verification_monthly_fee'=> (float) env('VERIFICATION_MONTHLY_FEE', 7.50),
    'firebase_server_key'     => env('FIREBASE_SERVER_KEY', ''),
    'firebase_project_id'     => env('FIREBASE_PROJECT_ID', ''),

    // Flutterwave
    'flw_public_key'          => env('FLUTTERWAVE_PUBLIC_KEY', ''),
    'flw_secret_key'          => env('FLUTTERWAVE_SECRET_KEY', ''),
    'flw_encryption_key'      => env('FLUTTERWAVE_ENCRYPTION_KEY', ''),
    'flw_webhook_hash'        => env('FLUTTERWAVE_WEBHOOK_HASH', ''),

    // Subscription plans (USD)
    'plans' => [
        'store' => [
            '1month' => ['label' => '1 Month', 'amount' => 2.50, 'months' => 1],
        ],
        'verification' => [
            '1month'  => ['label' => '1 Month',  'amount' => 7.50,  'months' => 1,  'discount' => null,  'saving' => null],
            '6months' => ['label' => '6 Months', 'amount' => 34.65, 'months' => 6,  'discount' => 23,    'saving' => 10.35],
            '1year'   => ['label' => '1 Year',   'amount' => 63.00, 'months' => 12, 'discount' => 30,    'saving' => 27.00],
        ],
    ],
];
