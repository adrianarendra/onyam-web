<?php

/*
|--------------------------------------------------------------------------
| Data Usaha D.ONYAM
|--------------------------------------------------------------------------
|
| Sumber: company profile D.ONYAM (SPEC.md Bagian 5). Halaman publik membaca
| nilai ini lewat config('onyam.<kunci>'), jangan menulis data usaha
| langsung di Blade.
|
*/

return [

    'nama_usaha' => 'D.ONYAM',

    'tagline' => 'Teman Sejati di Tiap Rasa Lapar',

    'deskripsi' => 'D.ONYAM adalah brand kuliner yang berdiri sejak 2026 dan lahir di lingkungan kampus. '
        .'Kami menyediakan comfort food yang praktis untuk masyarakat dengan mobilitas tinggi.',

    // Nomor WhatsApp admin dari Effi (dikonfirmasi Fahmi). Nomor di company profile kurang satu digit.
    'whatsapp_admin' => env('ONYAM_WA_ADMIN', '6287714013351'),

    'instagram' => 'https://instagram.com/do.nyamnyam',

    'tiktok' => 'https://tiktok.com/@d.onyamnyam',

    'hari_po' => ['Fleksibel'],

    'batas_jam_antar' => '10:00',

    'titik_ambil' => ['Gedung Kimia UNESA'],

    // Gambar QRIS statis belum ada, menunggu konfirmasi mitra.
    'qris_path' => 'images/qris-onyam.png',

    'logo_path' => 'images/logo-onyam.png',

];
