<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Portfolio Owner
    |--------------------------------------------------------------------------
    |
    | The single account allowed to manage projects. It is created by the
    | database seeder (php artisan db:seed) from these environment values.
    |
    */

    'owner' => [
        'name' => env('OWNER_NAME', 'Portfolio Owner'),
        'email' => env('OWNER_EMAIL', 'owner@example.com'),
        'password' => env('OWNER_PASSWORD'),
    ],

];
