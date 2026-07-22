<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Seeded administrator account
    |--------------------------------------------------------------------------
    |
    | These values are read from the environment and used by DatabaseSeeder.
    | Keep production credentials in the server's .env file and never commit
    | the real password to source control.
    |
    */
    'credentials' => [
        'name' => env('ADMIN_NAME'),
        'username' => env('ADMIN_USERNAME'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
