<?php

use App\Enums\KategoriMenu;
use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function buatMenuUji(string $namaMenu, int $hargaDasar, int $kodePembeda = 0, bool $tersedia = true): Menu
{
    return Menu::create([
        'nama_menu' => $namaMenu,
        'kategori' => KategoriMenu::OnyamBread,
        'harga_dasar' => $hargaDasar,
        'kode_pembeda' => $kodePembeda,
        'deskripsi' => 'Deskripsi contoh untuk ' . $namaMenu,
        'is_available' => $tersedia,
    ]);
}

test('halaman utama hanya menampilkan menu yang tersedia', function () {
    $tersedia = buatMenuUji('Chicken Katsu Sandwich', 15000, 0, true);
    $tidakTersedia = buatMenuUji('Menu Habis', 12000, 100, false);

    $response = $this->get(route('beranda'));

    $response->assertOk()
        ->assertSee($tersedia->nama_menu)
        ->assertSee('Rp 15.000')
        ->assertDontSee($tidakTersedia->nama_menu);
});

test('pembeli dapat mengirim po dan total dihitung di server', function () {
    $katsu = buatMenuUji('Chicken Katsu Sandwich', 15000, 0, true);
    $bread = buatMenuUji('Onyam Bread', 6000, 100, true);

    $besok = now()->addDay()->format('Y-m-d');

    $response = $this->post(route('po.store'), [
        'nama_pemesan' => 'Pemesan Uji 01',
        'no_wa' => '081234567890',
        'tanggal_ambil' => $besok,
        'lokasi_ambil' => 'Gedung Matematika UNESA',
        'metode_pembayaran' => MetodePembayaran::Qris->value,
        'catatan' => 'Saus dipisah',
        'items' => [
            $katsu->id => 2,
            $bread->id => 1,
        ],
    ]);

    $order = Order::firstOrFail();

    $response->assertRedirect(route('po.show', $order));

    expect($order->nama_pemesan)->toBe('Pemesan Uji 01');
    expect($order->status_pembayaran)->toBe(StatusPembayaran::BelumBayar);
    expect($order->status_pesanan)->toBe(StatusPesanan::Menunggu);
    expect($order->total_harga)->toBe(36100);
    expect($order->items)->toHaveCount(2);
});

test('validasi menolak nomor wa tidak valid, tanggal hari ini, item kosong, dan menu tidak tersedia', function () {
    $menuHabis = buatMenuUji('Menu Kosong', 10000, 0, false);
    $menuAktif = buatMenuUji('Sausage Sandwich', 10000, 100, true);

    $this->post(route('po.store'), [
        'nama_pemesan' => 'Pemesan Uji 02',
        'no_wa' => '0219999',
        'tanggal_ambil' => now()->format('Y-m-d'),
        'lokasi_ambil' => 'Joglo Kimia UNESA',
        'metode_pembayaran' => MetodePembayaran::Qris->value,
        'items' => [
            $menuAktif->id => 0,
        ],
    ])->assertSessionHasErrors(['no_wa', 'tanggal_ambil', 'items']);

    $this->post(route('po.store'), [
        'nama_pemesan' => 'Pemesan Uji 03',
        'no_wa' => '081234567890',
        'tanggal_ambil' => now()->addDay()->format('Y-m-d'),
        'lokasi_ambil' => 'Joglo Kimia UNESA',
        'metode_pembayaran' => MetodePembayaran::Cash->value,
        'items' => [
            $menuHabis->id => 1,
        ],
    ])->assertSessionHasErrors(['items']);

    expect(Order::count())->toBe(0);
});

test('halaman bukti po menampilkan kode po, nomor wa tersamar, nominal pas, dan tautan wa admin', function () {
    $menu = buatMenuUji('Nasi Bakar Ayam Suwir', 8500, 0, true);
    $order = Order::create([
        'nama_pemesan' => 'Pemesan Uji 04',
        'no_wa' => '081234567890',
        'tanggal_ambil' => now()->addDay()->format('Y-m-d'),
        'lokasi_ambil' => 'Joglo Kimia UNESA',
        'metode_pembayaran' => MetodePembayaran::Qris,
    ]);
    $order->items()->create(['menu_id' => $menu->id, 'qty' => 2]);
    $order->refresh();

    $response = $this->get(route('po.show', $order));

    $response->assertOk()
        ->assertSee($order->kode_po)
        ->assertSee($order->no_wa_tersamar)
        ->assertDontSee('081234567890')
        ->assertSee('Rp 17.000')
        ->assertSee('Konfirmasi ke Admin')
        ->assertSee('https://wa.me/' . config('onyam.whatsapp_admin'), false);
});
