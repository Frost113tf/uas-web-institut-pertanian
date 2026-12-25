<?php

// Akun awal yang dibuat seeder. Nilainya dari .env supaya password tidak tertulis di kode.
return [
    'admin' => [
        'email' => env('SEED_ADMIN_EMAIL'),
        'password' => env('SEED_ADMIN_PASSWORD'),
    ],
    'editor' => [
        'email' => env('SEED_EDITOR_EMAIL'),
        'password' => env('SEED_EDITOR_PASSWORD'),
    ],
];
