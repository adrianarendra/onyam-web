<?php

use App\Enums\KategoriMenu;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Filament\Resources\Orders\Actions\UbahStatusPesananAction;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->travelTo('2026-12-07 08:00:00');

    $this->actingAs(User::create([
        'name' => 'Admin Contoh',
        'email' => 'admin@onyam.test',
        'password' => 'password',
    ]));

    $menu = Menu::create([
        'nama_menu' => 'Chicken Katsu Sandwich',
        'kategori' => KategoriMenu::OnyamBread,
        'harga_dasar' => 15000,
    ]);

    $this->po = [
        'belumBayarAktif' => orderTabsBuatPo($menu, StatusPembayaran::BelumBayar, StatusPesanan::Menunggu, '2026-12-07'),
        'lunasAktif' => orderTabsBuatPo($menu, StatusPembayaran::Lunas, StatusPesanan::Diproses, '2026-12-08'),
        'lunasDibatalkan' => orderTabsBuatPo($menu, StatusPembayaran::Lunas, StatusPesanan::Dibatalkan, '2026-12-07'),
        'belumBayarDibatalkan' => orderTabsBuatPo($menu, StatusPembayaran::BelumBayar, StatusPesanan::Dibatalkan, '2026-12-08'),
    ];
});

/**
 * Membuat PO contoh tanpa Factory (Factory milik Sebastian).
 */
function orderTabsBuatPo(Menu $menu, StatusPembayaran $statusPembayaran, StatusPesanan $statusPesanan, string $tanggalAmbil): Order
{
    $order = Order::create([
        'nama_pemesan' => 'Pembeli Contoh',
        'no_wa' => '081200000000',
        'tanggal_ambil' => $tanggalAmbil,
        'lokasi_ambil' => 'Gedung Kimia UNESA',
        'status_pembayaran' => $statusPembayaran,
        'status_pesanan' => $statusPesanan,
    ]);

    $order->items()->create(['menu_id' => $menu->id, 'qty' => 1]);

    return $order->fresh();
}

test('setiap tab hanya berisi PO yang sesuai aturannya', function (string $tab, array $harusTampil, array $tidakBolehTampil) {
    $pilihPo = fn (array $nama): array => array_map(fn (string $kunci): Order => $this->po[$kunci], $nama);

    $halaman = Livewire::test(ListOrders::class)
        ->set('activeTab', $tab)
        ->assertCanSeeTableRecords($pilihPo($harusTampil))
        ->assertCountTableRecords(count($harusTampil));

    if ($tidakBolehTampil !== []) {
        $halaman->assertCanNotSeeTableRecords($pilihPo($tidakBolehTampil));
    }
})->with([
    'Lunas tanpa PO lunas yang dibatalkan' => ['lunas', ['lunasAktif'], ['lunasDibatalkan', 'belumBayarAktif', 'belumBayarDibatalkan']],
    'Belum Bayar hanya yang aktif' => ['belum_bayar', ['belumBayarAktif'], ['belumBayarDibatalkan', 'lunasAktif', 'lunasDibatalkan']],
    'Dibatalkan apa pun status bayarnya' => ['dibatalkan', ['lunasDibatalkan', 'belumBayarDibatalkan'], ['lunasAktif', 'belumBayarAktif']],
    'Ambil Hari Ini hanya yang aktif' => ['ambil_hari_ini', ['belumBayarAktif'], ['lunasDibatalkan', 'lunasAktif', 'belumBayarDibatalkan']],
    'Semua berisi keempat PO' => ['semua', ['belumBayarAktif', 'lunasAktif', 'lunasDibatalkan', 'belumBayarDibatalkan'], []],
]);

test('angka badge setiap tab sama dengan jumlah isi tabnya', function () {
    $halaman = Livewire::test(ListOrders::class);
    $tabs = $halaman->instance()->getCachedTabs();

    expect(array_map(fn ($tab): int => $tab->getBadge(), $tabs))->toBe([
        'semua' => 4,
        'belum_bayar' => 1,
        'lunas' => 1,
        'ambil_hari_ini' => 1,
        'dibatalkan' => 2,
    ]);

    foreach ($tabs as $kunci => $tab) {
        Livewire::test(ListOrders::class)
            ->set('activeTab', $kunci)
            ->assertCountTableRecords($tab->getBadge());
    }

    expect(OrderResource::getNavigationBadge())->toBe('1');
});

test('membatalkan PO lunas menampilkan peringatan lalu memindahkannya ke tab Dibatalkan', function () {
    $poLunas = $this->po['lunasAktif'];

    Livewire::test(ListOrders::class)
        ->set('activeTab', 'lunas')
        ->mountTableAction('ubahStatusPesanan', $poLunas)
        ->assertMountedActionModalDontSee(UbahStatusPesananAction::PERINGATAN_BATAL_LUNAS)
        ->setTableActionData(['status_pesanan' => StatusPesanan::Dibatalkan->value])
        ->assertMountedActionModalSee(UbahStatusPesananAction::PERINGATAN_BATAL_LUNAS)
        ->callMountedTableAction()
        ->assertHasNoTableActionErrors()
        ->assertNotified($poLunas->kode_po.' dibatalkan dan dipindahkan ke tab Dibatalkan')
        ->assertCanNotSeeTableRecords([$poLunas]);

    expect($poLunas->fresh()->status_pesanan)->toBe(StatusPesanan::Dibatalkan)
        ->and($poLunas->fresh()->status_pembayaran)->toBe(StatusPembayaran::Lunas);

    Livewire::test(ListOrders::class)
        ->set('activeTab', 'dibatalkan')
        ->assertCanSeeTableRecords([$poLunas])
        ->assertCountTableRecords(3)
        ->assertTableActionHidden('tandaiLunas', $poLunas->fresh());
});

test('peringatan pembatalan tidak muncul untuk PO yang belum bayar', function () {
    Livewire::test(ListOrders::class)
        ->mountTableAction('ubahStatusPesanan', $this->po['belumBayarAktif'])
        ->setTableActionData(['status_pesanan' => StatusPesanan::Dibatalkan->value])
        ->assertMountedActionModalDontSee(UbahStatusPesananAction::PERINGATAN_BATAL_LUNAS);
});

test('user admin mengimplementasikan FilamentUser dan boleh mengakses panel admin', function () {
    $user = User::where('email', 'admin@onyam.test')->firstOrFail();

    expect($user)->toBeInstanceOf(FilamentUser::class)
        ->and($user->canAccessPanel(Filament::getPanel('admin')))->toBeTrue();
});
