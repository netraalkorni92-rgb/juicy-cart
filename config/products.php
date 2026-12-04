<?php

// Satuan stok = gram. null = belum ditentukan (tampil sebagai placeholder).
return [
    // ganti dengan data asli toko
    ['slug' => 'apel',    'name' => 'Apel',    'image' => 'images/buah/apel.jpg',
     'price_peti' => 200000, 'kg_per_peti' => 10, 'stock_g' => 25000],

    // stok di bawah 500 g, jadi tidak bisa dibeli
    ['slug' => 'alpukat', 'name' => 'Alpukat', 'image' => 'images/buah/alpukat.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => 300],

    ['slug' => 'pisang',     'name' => 'Pisang',     'image' => 'images/buah/pisang.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => null],
    ['slug' => 'lemon',      'name' => 'Lemon',      'image' => 'images/buah/lemon.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => null],
    ['slug' => 'semangka',   'name' => 'Semangka',   'image' => 'images/buah/semangka.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => null],
    ['slug' => 'jeruk',      'name' => 'Jeruk',      'image' => 'images/buah/jeruk.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => null],
    ['slug' => 'buah-naga',  'name' => 'Buah Naga',  'image' => 'images/buah/buah-naga.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => null],
    ['slug' => 'melon',      'name' => 'Melon',      'image' => 'images/buah/melon.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => null],
    ['slug' => 'nanas',      'name' => 'Nanas',      'image' => 'images/buah/nanas.jpg',
     'price_peti' => null, 'kg_per_peti' => null, 'stock_g' => null],
];