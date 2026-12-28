<?php

return [
    'google_drive' => [
        // Path to service account JSON (storage/app/google-drive-service-account.json)
        // Leave empty to use storage/app/google-drive-service-account.json (resolved at runtime).
        'service_account_path' => env('GOOGLE_DRIVE_SERVICE_ACCOUNT_PATH'),
        // Raw JSON or base64-encoded JSON for serverless environments (e.g. Vercel).
        'service_account_json' => env('GOOGLE_DRIVE_SERVICE_ACCOUNT_JSON'),
        // drive.readonly = download only | drive = download + share folder access
        'scope' => env('GOOGLE_DRIVE_SCOPE', 'https://www.googleapis.com/auth/drive'),
    ],
    'drive_access' => [
        // reader = view only, commenter = view + comment
        'role' => env('GOOGLE_DRIVE_ACCESS_ROLE', 'reader'),
    ],
    'default_download_limit' => (int) env('DIGITAL_PRODUCT_DOWNLOAD_LIMIT', 3),
];
