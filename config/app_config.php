<?php

return [
    'app_name' => 'Sistem Distribusi Hasil Panen',
    'app_version' => '1.0.0',
    'support_email' => 'support@distribusi-panen.local',

    'statuses' => [
        'harvest' => [
            'ready' => 'Siap Diambil',
            'distributed' => 'Sudah Didistribusi',
            'sold' => 'Terjual',
        ],
        'distribution' => [
            'pending' => 'Menunggu Pengambilan',
            'in_transit' => 'Dalam Perjalanan',
            'delivered' => 'Terkirim',
        ],
        'transaction' => [
            'pending' => 'Menunggu',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ],
    ],

    'roles' => [
        'petani' => 'Petani',
        'pengepul' => 'Pengepul',
        'admin' => 'Admin',
    ],
];
