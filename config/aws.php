<?php

return [

    'key'    => env('AWS_ACCESS_KEY_ID'),
    'secret' => env('AWS_SECRET_ACCESS_KEY'),
    'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),

    'secrets_manager' => [
        'enabled'     => env('AWS_SECRETS_MANAGER_ENABLED', false),
        'secret_name' => env('AWS_SECRETS_MANAGER_SECRET_NAME', ''),
    ],

];
