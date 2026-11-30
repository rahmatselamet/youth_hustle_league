<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'osrm' => [
        'base_url' => env('OSRM_BASE_URL', 'https://router.project-osrm.org'),
    ],

    'whatsapp' => [
        'base_url' => env('EVOLUTION_BASE_URL', 'http://localhost:8080'),
        'api_key' => env('EVOLUTION_API_KEY'),
        'instance' => env('EVOLUTION_INSTANCE', 'sona'),
        'webhook_secret' => env('WA_WEBHOOK_SECRET'),
        'branch_id' => env('WA_BRANCH_ID', 4),
        'dry_run' => env('WA_DRY_RUN', true),
        'test_numbers' => env('WA_TEST_NUMBERS', ''),
        'reply_delay_min' => env('WA_REPLY_DELAY_MIN', 2),
        'reply_delay_max' => env('WA_REPLY_DELAY_MAX', 5),

        // --- Phase B ---
        'persona_name' => env('WA_PERSONA_NAME', 'Alexa'),
        'company_name' => env('WA_COMPANY_NAME', 'SONA'),
        'open_mon_fri' => env('WA_OPEN_MON_FRI', '08:00-20:00'),
        'open_sat' => env('WA_OPEN_SAT', '08:00-16:00'),
        'closed_sunday' => env('WA_CLOSED_SUNDAY', true),
        'handoff_hours' => env('WA_HANDOFF_HOURS', 12),
        'history_limit' => env('WA_HISTORY_LIMIT', 5),
        'product_limit' => env('WA_PRODUCT_LIMIT', 50),
        'max_qty' => env('WA_MAX_QTY', 50),
        'max_attempts' => env('WA_MAX_ATTEMPTS', 3),

        // --- persona & perilaku ---
        'signature' => env('WA_SIGNATURE', 'Alexa'),
        'prompt_path' => env('WA_PROMPT_PATH', resource_path('prompts/alexa.md')),
        'priority_part_codes' => env('WA_PRIORITY_PART_CODES', 'SN0001'),
        'product_choice_limit' => env('WA_PRODUCT_CHOICE_LIMIT', 3),
        'product_attempts' => env('WA_PRODUCT_ATTEMPTS', 3),

        // --- produk yang dilayani bot ---
        'allowed_part_codes' => env('WA_ALLOWED_PART_CODES', 'SN0001,SN0002,SN0003'),

        // --- perilaku balas (jeda, centang biru, typing) ---
        'read_delay_min' => env('WA_READ_DELAY_MIN', 3),
        'read_delay_max' => env('WA_READ_DELAY_MAX', 5),
        'typing_ratio' => env('WA_TYPING_RATIO', 0.1),
        'typing_min' => env('WA_TYPING_MIN', 4),
        'typing_max' => env('WA_TYPING_MAX', 12),
        'test_fast' => env('WA_TEST_FAST', false),

        // --- handoff & admin ---
        'admin_numbers' => env('WA_ADMIN_NUMBERS', ''),
        'human_pause_minutes' => env('WA_HUMAN_PAUSE_MINUTES', 30),
        'reminder_minutes' => env('WA_REMINDER_MINUTES', 5),
    ],

    'ai' => [
        'gemini_api_key' => env('GEMINI_API_KEY'),
        'gemini_model' => env('GEMINI_MODEL', 'gemini-3.1-flash-lite'),
        'gemini_fallback_model' => env('GEMINI_FALLBACK_MODEL', 'gemini-3.5-flash-lite'),
        'gemini_base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        'gemini_timeout' => env('GEMINI_TIMEOUT', 45),
    ],

];
