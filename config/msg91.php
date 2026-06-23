<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MSG91 Messaging (SMS + WhatsApp)
    |--------------------------------------------------------------------------
    |
    | Set MSG91_ENABLED=true and fill credentials after purchasing MSG91.
    | While disabled, messages are logged only (dry-run).
    |
    */

    'enabled' => env('MSG91_ENABLED', false),

    'auth_key' => env('MSG91_AUTH_KEY'),

    'base_url' => env('MSG91_BASE_URL', 'https://control.msg91.com/api/v5'),

    /*
    |--------------------------------------------------------------------------
    | PUC Expiry Reminders
    |--------------------------------------------------------------------------
    */

    'puc_expiry_reminder_days' => (int) env('PUC_EXPIRY_REMINDER_DAYS', 7),

    'center_display_name' => env('MESSAGING_CENTER_NAME', env('APP_NAME', 'Pollution Control Center')),

    'sms' => [
        'enabled' => env('MSG91_SMS_ENABLED', true),
        'sender_id' => env('MSG91_SMS_SENDER_ID'),
        'template_id' => env('MSG91_SMS_TEMPLATE_ID'),
        'short_url' => env('MSG91_SMS_SHORT_URL', '0'),
        // Map template variable keys (VAR1, VAR2, …) to reminder data fields.
        'variable_map' => [
            'VAR1' => 'owner_name',
            'VAR2' => 'registration_number',
            'VAR3' => 'expiry_date',
            'VAR4' => 'center_name',
        ],
    ],

    'whatsapp' => [
        'enabled' => env('MSG91_WHATSAPP_ENABLED', true),
        'integrated_number' => env('MSG91_WHATSAPP_INTEGRATED_NUMBER'),
        'template_name' => env('MSG91_WHATSAPP_TEMPLATE_NAME'),
        'language' => env('MSG91_WHATSAPP_TEMPLATE_LANGUAGE', 'en'),
        // Map WhatsApp body component keys to reminder data fields.
        'component_map' => [
            'body_1' => 'owner_name',
            'body_2' => 'registration_number',
            'body_3' => 'expiry_date',
            'body_4' => 'center_name',
        ],
    ],

];
