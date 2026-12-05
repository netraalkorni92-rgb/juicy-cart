<?php

// CONTOH pesanan untuk menguji tampilan. Nanti diganti tabel `orders` di database.
// status: 1 Pesanan masuk, 2 Dikonfirmasi admin, 3 Dalam perjalanan, 4 Bongkar muat, 5 Pesanan selesai
// null = belum ditentukan (tampil sebagai placeholder).
return [
    [
        'number' => 'JC-0001', 'barcode' => 'JC-0001-P1', 'status' => 3,
        'service' => 'Ekspres', 'payment' => 'Midtrans', 'distance_km' => 19,
        'courier' => null, 'address' => 'Jl. Raya Banjaran No. 1 (contoh)', 'ongkir' => null,
        'items' => [
            ['slug' => 'apel', 'unit' => '1000', 'qty' => 3],
            ['slug' => 'apel', 'unit' => 'peti', 'qty' => 1],
        ],
        'log' => [1 => '2026-12-05 08:15', 2 => '2026-12-05 08:40', 3 => '2026-12-05 09:30'],
    ],
    [
        'number' => 'JC-0002', 'barcode' => 'JC-0002-P1', 'status' => 5,
        'service' => 'Reguler', 'payment' => 'Tunai', 'distance_km' => 8,
        'courier' => null, 'address' => 'Jl. Contoh No. 5, Kota (contoh)', 'ongkir' => null,
        'items' => [
            ['slug' => 'apel', 'unit' => '500', 'qty' => 2],
        ],
        'log' => [
            1 => '2026-12-03 10:05', 2 => '2026-12-03 10:20', 3 => '2026-12-03 11:00',
            4 => '2026-12-03 11:35', 5 => '2026-12-03 11:50',
        ],
    ],
    [
        'number' => 'JC-0003', 'barcode' => 'JC-0003-P1', 'status' => 2,
        'service' => 'Reguler', 'payment' => 'Tunai', 'distance_km' => 6,
        'courier' => null, 'address' => 'Jl. Contoh No. 9, Banjaran (contoh)', 'ongkir' => 15000, // CONTOH
        'items' => [
            ['slug' => 'apel', 'unit' => '500', 'qty' => 2],
        ],
        'log' => [1 => '2026-12-04 15:20', 2 => '2026-12-04 15:45'],
    ],
    [
        'number' => 'JC-0004', 'barcode' => 'JC-0004-P1', 'status' => 5,
        'service' => 'Reguler', 'payment' => 'Midtrans', 'distance_km' => 12,
        'courier' => null, 'address' => 'Jl. Contoh No. 12, Kota (contoh)', 'ongkir' => null,
        'items' => [
            ['slug' => 'jeruk', 'unit' => 'peti', 'qty' => 1],
        ],
        'log' => [
            1 => '2026-11-20 09:00', 2 => '2026-11-20 09:15', 3 => '2026-11-20 10:00',
            4 => '2026-11-20 10:40', 5 => '2026-11-20 10:55',
        ],
    ],
    [
        'number' => 'JC-0005', 'barcode' => 'JC-0005-P1', 'status' => 5,
        'service' => 'Ekspres', 'payment' => 'Tunai', 'distance_km' => 22,
        'courier' => null, 'address' => 'Jl. Contoh No. 3, Kota (contoh)', 'ongkir' => 40000, // CONTOH
        'items' => [
            ['slug' => 'apel', 'unit' => 'peti', 'qty' => 2],
        ],
        'log' => [
            1 => '2026-11-28 13:10', 2 => '2026-11-28 13:25', 3 => '2026-11-28 14:00',
            4 => '2026-11-28 14:50', 5 => '2026-11-28 15:05',
        ],
    ],
    [
        'number' => 'JC-0006', 'barcode' => 'JC-0006-P1', 'status' => 5,
        'service' => 'Reguler', 'payment' => 'Midtrans', 'distance_km' => 4,
        'courier' => null, 'address' => 'Jl. Contoh No. 20, Banjaran (contoh)', 'ongkir' => null,
        'items' => [
            ['slug' => 'lemon', 'unit' => '1000', 'qty' => 1],
            ['slug' => 'apel',  'unit' => '1000', 'qty' => 2],
        ],
        'log' => [
            1 => '2026-11-12 16:00', 2 => '2026-11-12 16:10', 3 => '2026-11-12 16:40',
            4 => '2026-11-12 17:00', 5 => '2026-11-12 17:10',
        ],
    ],
];