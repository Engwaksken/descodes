<?php

return [
    'host' => env('MAIL_HOST', '127.0.0.1'),
    'port' => env('MAIL_PORT', 587),
    'username' => env('MAIL_USERNAME'),
    'password' => env('MAIL_PASSWORD'),
    'encryption' => env('MAIL_ENCRYPTION', 'tls'), // 'tls', 'ssl', or null
    'from_address' => env('MAIL_FROM_ADDRESS', 'info@descodesuganda.org'),
    'from_name' => env('MAIL_FROM_NAME', 'Descodes Uganda Holdings'),
    'admin_notify_address' => env('ADMIN_NOTIFY_EMAIL', env('MAIL_FROM_ADDRESS', 'info@descodesuganda.org')),

    // Set to false to disable SMTP auth (e.g. local mailhog/mailpit without credentials)
    'smtp_auth' => env('MAIL_SMTP_AUTH', true),

    // When true, uses PHP's built-in mail() instead of SMTP (quick local testing only)
    'use_php_mail' => env('MAIL_USE_PHP_MAIL', false),
];
