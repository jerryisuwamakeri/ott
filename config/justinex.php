<?php

return [
    'admin_btc_wallet'        => env('ADMIN_BTC_WALLET', ''),
    'platform_fee_percent'    => (int) env('ADMIN_PLATFORM_FEE_PERCENT', 10),
    'store_monthly_fee'       => (float) env('STORE_MONTHLY_FEE', 15),
    'verification_monthly_fee'=> (float) env('VERIFICATION_MONTHLY_FEE', 10),
    'firebase_server_key'     => env('FIREBASE_SERVER_KEY', ''),
    'firebase_project_id'     => env('FIREBASE_PROJECT_ID', ''),
];
