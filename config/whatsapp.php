
<?php

return [
    'api_version' => env('WHATSAPP_CLOUD_API_VERSION'),

    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),

    'business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID'),

    'access_token' => env('WHATSAPP_ACCESS_TOKEN'),

    'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),

    'app_secret' => env('WHATSAPP_APP_SECRET'),

    'otp_template' => env(
        'WHATSAPP_OTP_TEMPLATE',
        'palopo_greencare_otp'
    ),

    'otp_language' => env('WHATSAPP_OTP_LANGUAGE', 'id_ID'),
];
