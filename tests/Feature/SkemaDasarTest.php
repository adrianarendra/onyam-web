<?php

use App\Enums\KategoriMenu;
use App\Enums\StatusPembayaran;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Membuat menu contoh tanpa Factory (Factory milik Sebastian).
 */
function skemaDasarMenu(string $namaMenu, int $hargaDasar, int $kodePembeda = 0): Menu
{
    return Menu::create([
        'nama_menu' => $namaMenu,
        'kategori' => KategoriMenu::OnyamBread,
        'harga_dasar' => $hargaDasar,
        'kode_pembeda' => $kodePembeda,
    ]);
}

/**
 * Membuat PO contoh dengan data samaran tanpa Factory.
 *
 * @param  array<string, mixed>  $atribut
 */
function skemaDasarOrder(array $atribut = []): Order
{
    return Order::create([
        'nama_pemesan' => 'Pembeli Contoh',
        'no_wa' => '081200000000',
        'tanggal_ambil' => '2026-12-01',
        'lokasi_ambil' => 'Gedung Matematika UNESA',
        ...$atribut,
    ]);
}

test('harga_jual terisi dari harga_dasar ditambah kode_pembeda', function () {
    $menu = skemaDasarMenu('Onyam Bread', 6000, 100);

    expect($menu->harga_jual)->toBe(6100);
    expect($menu->fresh()->harga_jual)->toBe(6100);

    $menu->update(['kode_pembeda' => 200]);

    expect($menu->fresh()->harga_jual)->toBe(6200);
});

test('database menolak dua menu dengan harga_jual yang sama', function () {
    skemaDasarMenu('Sausage Sandwich', 10000);

    expect(fn () => skemaDasarMenu('Menu Bentrok', 9900, 100))
        ->toThrow(UniqueConstraintViolationException::class);

    expect(Menu::count())->toBe(1);
});

test('total_harga selalu sama dengan jumlah subtotal saat item ditambah, diubah, dan dihapus', function () {
    $katsu = skemaDasarMenu('Chicken Katsu Sandwich', 15000);
    $sosis = skemaDasarMenu('Sausage Sandwich', 10000);
    $order = skemaDasarOrder();

    $itemKatsu = $order->items()->create(['menu_id' => $katsu->id, 'qty' => 2]);

    expect($itemKatsu->harga_satuan)->toBe(15000);
    expect($itemKatsu->subtotal)->toBe(30000);
    expect($order->fresh()->total_harga)->toBe(30000);

    $itemSosis = $order->items()->create(['menu_id' => $sosis->id, 'qty' => 1]);

    expect($order->fresh()->total_harga)->toBe(40000);

    $itemSosis->update(['qty' => 3]);

    expect($itemSosis->fresh()->subtotal)->toBe(30000);
    expect($order->fresh()->total_harga)->toBe(60000);

    $itemKatsu->delete();

    expect($order->fresh()->total_harga)->toBe(30000);
});

test('kode_po berformat PO-YYYYMMDD-NNN dan bernomor urut per hari', function () {
    $this->travelTo('2026-11-27 08:30:00');

    $poPertama = skemaDasarOrder();
    $poKedua = skemaDasarOrder();

    expect($poPertama->kode_po)->toBe('PO-20261127-001');
    expect($poKedua->kode_po)->toBe('PO-20261127-002');

    $this->travelTo('2026-11-28 08:30:00');

    expect(skemaDasarOrder()->kode_po)->toBe('PO-20261128-001');
});

test('kode_po berikutnya memakai nomor terbesar hari ini, bukan jumlah PO', function () {
    $this->travelTo('2026-11-27 08:30:00');
    skemaDasarOrder(['kode_po' => 'PO-20261127-001']);
    skemaDasarOrder(['kode_po' => 'PO-20261127-005']);

    $poBaru = skemaDasarOrder();

    expect($poBaru->kode_po)->toBe('PO-20261127-006');
});

test('menu yang sudah punya item pesanan tidak bisa dihapus', function () {
    $menu = skemaDasarMenu('Chicken Katsu Sandwich', 15000);
    skemaDasarOrder()->items()->create(['menu_id' => $menu->id, 'qty' => 1]);

    expect(fn () => $menu->delete())->toThrow(QueryException::class);

    $this->assertModelExists($menu);
});

test('scope nominal mengembalikan semua PO dengan total kembar', function () {
    $katsu = skemaDasarMenu('Chicken Katsu Sandwich', 15000);
    $sosis = skemaDasarMenu('Sausage Sandwich', 10000);

    $poKatsu = skemaDasarOrder(['nama_pemesan' => 'Pembeli A']);
    $poKatsu->items()->create(['menu_id' => $katsu->id, 'qty' => 2]);

    $poSosis = skemaDasarOrder(['nama_pemesan' => 'Pembeli B']);
    $poSosis->items()->create(['menu_id' => $sosis->id, 'qty' => 3]);

    $poLain = skemaDasarOrder(['nama_pemesan' => 'Pembeli C']);
    $poLain->items()->create(['menu_id' => $katsu->id, 'qty' => 1]);

    $hasil = Order::nominal(30000)->get();

    expect($hasil->modelKeys())->toEqualCanonicalizing([$poKatsu->id, $poSosis->id]);
    expect(Order::belumBayar()->nominal(30000)->count())->toBe(2);

    $poSosis->update(['status_pembayaran' => StatusPembayaran::Lunas]);

    expect(Order::belumBayar()->nominal(30000)->pluck('id')->all())->toBe([$poKatsu->id]);
});

test('gambar_url memakai asset, storage publik, atau placeholder sesuai isi kolom gambar', function () {
    $menuBawaan = skemaDasarMenu('Nasi Kepal Ayam Suwir', 6000);
    $menuBawaan->gambar = 'images/menu/nasi-kepal-ayam-suwir.jpeg';

    $menuUnggahan = skemaDasarMenu('Sausage Sandwich', 10000);
    $menuUnggahan->gambar = 'menu/sosis.jpg';

    $menuTanpaGambar = skemaDasarMenu('Chicken Katsu Sandwich', 15000);

    expect($menuBawaan->gambar_url)
        ->toEndWith('/images/menu/nasi-kepal-ayam-suwir.jpeg')
        ->not->toContain('/storage/');
    expect($menuUnggahan->gambar_url)->toEndWith('/storage/menu/sosis.jpg');
    expect($menuTanpaGambar->gambar_url)->toEndWith('/images/placeholder-menu.png');
});
