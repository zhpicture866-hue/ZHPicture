<?php

return [
    // Nama diambil dari users.fullname lewat relasi Customer::user()
    'user_phone'    => 'phone',          // kolom nomor HP di tabel users
    'fallback_phone'=> 'shipping_phone', // dipakai jika nomor di users kosong
    'user_nickname' => 'nickname',             // isi nama kolom di users jika ada

    // Tahap Customer Journey di menu Task.
    // levels : 1 Lead, 2 Prospek, 3 New Customer, 4 Silver, 5 Gold, 6 Platinum
    // scripts: nama Tahapan di menu Template yang tampil pada tab tersebut
    'journey' => [
        'leads'       => ['label' => 'FU Leads', 'levels' => [1], 'scripts' => ['LEADS', 'FU LEADS'], 'show_last_transaction' => false, 'moves_to' => 'prospek'],
        'prospek'     => ['label' => 'FU Prospek', 'levels' => [2], 'scripts' => ['PROSPEK', 'INFO RESERVASI', 'RESERVASI', 'FL'], 'receives_from' => 'leads'],
        'after-sales' => ['label' => 'FU After Sales', 'levels' => [3, 4, 5, 6], 'scripts' => ['SURVEY', 'REVIEW', 'AFTER SALES']],
        'reaktivasi'  => ['label' => 'FU Reaktivasi', 'levels' => [3, 4, 5, 6], 'scripts' => ['REAKTIVASI'], 'follow_up' => true],
    ],

    // Jadwal reaktivasi: hari sejak transaksi terakhir.
    // Tiap jadwal memakai script dengan Tahapan "FU H+n", mis. "FU H+7".
    'follow_up_days' => [1, 7, 30, 90, 360],

    'default_sapaan' => 'Kak',

    'layout'  => 'tablar::page',
    'section' => 'content',

    // Tambahkan middleware role jika perlu, mis. ['auth', 'role:Super-Admin']
    'middleware' => ['auth'],
];
