<?php

return [
    'template_path' => env('WEBVIEW_TEMPLATE_PATH', dirname(base_path()) . DIRECTORY_SEPARATOR . 'android-webview-app'),
    'android_sdk'   => env('ANDROID_SDK_ROOT', env('ANDROID_HOME')),
    'java_home'     => env('JAVA_HOME'),
    'build_timeout' => (int) env('WEBVIEW_BUILD_TIMEOUT', 900),
    'fcm_server_key' => env('WEBVIEW_FCM_SERVER_KEY'),
    'build_price'   => (float) env('WEBVIEW_APP_BUILD_PRICE', 200),

    // local = Gradle on this server/PC | github = GitHub Actions cloud build
    'build_driver' => env('WEBVIEW_BUILD_DRIVER', 'local'),

    'github' => [
        'token'            => env('WEBVIEW_GITHUB_TOKEN'),
        'repo'             => env('WEBVIEW_GITHUB_REPO'), // owner/repo
        'workflow'         => env('WEBVIEW_GITHUB_WORKFLOW', 'build-webview.yml'),
        'ref'              => env('WEBVIEW_GITHUB_REF', 'main'),
        'callback_secret'  => env('WEBVIEW_GITHUB_CALLBACK_SECRET'),
    ],
];
