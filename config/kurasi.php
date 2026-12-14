<?php

return [
    // Akun admin awal. Di hosting, isi lewat environment variable.
    'admin_name'     => env('ADMIN_NAME', 'Administrator'),
    'admin_username' => env('ADMIN_USERNAME', 'admin'),
    'admin_password' => env('ADMIN_PASSWORD', 'admin123'),

    'pemilik' => [
        'nama' => 'M. Herdi Hamsah',
        'nim'  => '251011700925',
        'kelas' => '03SIFE001',
    ],
];
