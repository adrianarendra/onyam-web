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

    // Format internasional tanpa tanda plus, dari 08771413351 di company profile.
    'whatsapp_admin' => env('ONYAM_WA_ADMIN', '628771413351'),

    'instagram' => 'https://instagram.com/do.nyamnyam',

    'tiktok' => 'https://tiktok.com/@d.onyamnyam',

    // Placeholder, menunggu konfirmasi mitra (mitra menyebut PO dua kali seminggu).
    'hari_po' => ['Selasa', 'Jumat'],

    'batas_jam_antar' => '09:00',

    // Placeholder saran lokasi, menunggu konfirmasi mitra.
    'titik_ambil' => [
        'Gedung Matematika UNESA',
        'Joglo Kimia UNESA',
    ],

    // Gambar QRIS statis belum ada, menunggu konfirmasi mitra.
    'qris_path' => 'images/qris-onyam.png',

    'logo_path' => 'images/logo-onyam.png',

];
