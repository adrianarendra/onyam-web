<?php

namespace Database\Seeders;

use App\Enums\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Seeder;

/**
 * Empat menu D.ONYAM. Onyam Bread dan Onyam Rice adalah nama kategori, bukan menu.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarMenu = [
            [
                'nama_menu' => 'Chicken Katsu Sandwich',
                'kategori' => KategoriMenu::OnyamBread,
                'harga_dasar' => 15000,
                'kode_pembeda' => 0,
                'deskripsi' => 'Roti tawar lembut, fillet dada ayam katsu renyah, selada dan sayur segar, saus rahasia khas D.Onyam',
                'gambar' => 'images/menu/chicken-katsu-sandwich.jpg',
            ],
            [
                'nama_menu' => 'Sausage Sandwich',
                'kategori' => KategoriMenu::OnyamBread,
                'harga_dasar' => 10000,
                'kode_pembeda' => 0,
                'deskripsi' => 'Roti tawar lembut, sosis premium tebal dan juicy, selada dan sayur segar, saus rahasia khas D.Onyam',
                'gambar' => 'images/menu/sausage-sandwich.jpg',
            ],
            [
                'nama_menu' => 'Nasi Kepal Ayam Suwir',
                'kategori' => KategoriMenu::OnyamRice,
                'harga_dasar' => 6000,
                'kode_pembeda' => 0,
                'deskripsi' => 'Nasi gurih pulen dibentuk bulat, isian ayam suwir melimpah dengan bumbu rempah',
                'gambar' => 'images/menu/nasi-kepal-ayam-suwir.jpeg',
            ],
            [
                'nama_menu' => 'Nasi Bakar Ayam Suwir',
                'kategori' => KategoriMenu::OnyamRice,
                'harga_dasar' => 8500,
                'kode_pembeda' => 0,
                'deskripsi' => 'Nasi bakar daun jeruk yang aromatik, isian ayam suwir pedas',
                'gambar' => 'images/menu/nasi-bakar-ayam-suwir.jpg',
            ],
        ];

        foreach ($daftarMenu as $menu) {
            Menu::firstOrCreate(
                ['nama_menu' => $menu['nama_menu']],
                [
                    ...$menu,
                    // Diisi sendiri karena event saving tidak berjalan saat seeding.
                    'harga_jual' => $menu['harga_dasar'] + $menu['kode_pembeda'],
                    'is_available' => true,
                ],
            );
        }
    }
}
