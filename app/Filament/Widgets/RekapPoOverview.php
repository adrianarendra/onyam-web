<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Kartu rekap PO di dashboard admin (SPEC.md Bagian 6.B.3).
 * PO yang dibatalkan tidak dihitung (SPEC.md Bagian 3.2 poin 5).
 */
class RekapPoOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Rekap Pre-Order';

    protected ?string $pollingInterval = '30s';

    protected int|array|null $columns = ['default' => 2, 'lg' => 4];

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $poHariIni = Order::aktif()->whereDate('created_at', today())->count();
        $diambilHariIni = Order::aktif()->whereDate('tanggal_ambil', today())->count();

        $poBulanIni = Order::aktif()
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        $omzetLunas = (int) Order::aktif()->lunas()->sum('total_harga');
        $omzetLunasBulanIni = (int) Order::aktif()->lunas()
            ->whereBetween('tanggal_ambil', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('total_harga');

        $belumBayar = Order::aktif()->belumBayar();
        $jumlahBelumBayar = (clone $belumBayar)->count();
        $tagihanBelumBayar = (int) $belumBayar->sum('total_harga');

        return [
            Stat::make('PO Masuk Hari Ini', $poHariIni)
                ->description("{$diambilHariIni} PO diambil hari ini")
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->icon(Heroicon::OutlinedShoppingBag)
                ->chart($this->poTujuhHariTerakhir())
                ->color('primary'),

            Stat::make('PO Masuk Bulan Ini', $poBulanIni)
                ->description(now()->translatedFormat('F Y'))
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->icon(Heroicon::OutlinedCalendarDays)
                ->color('gray'),

            Stat::make('Omzet Lunas', static::rupiah($omzetLunas))
                ->description('Bulan ini '.static::rupiah($omzetLunasBulanIni))
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('success'),

            Stat::make('Tagihan Belum Bayar', static::rupiah($tagihanBelumBayar))
                ->description("{$jumlahBelumBayar} PO menunggu pembayaran")
                ->icon(Heroicon::OutlinedClock)
                ->color('warning'),
        ];
    }

    /**
     * Jumlah PO masuk per hari selama 7 hari terakhir, untuk grafik kecil di kartu.
     *
     * @return list<int>
     */
    private function poTujuhHariTerakhir(): array
    {
        $perTanggal = Order::aktif()
            ->where('created_at', '>=', today()->subDays(6))
            ->pluck('created_at')
            ->countBy(fn ($dibuat): string => $dibuat->toDateString());

        return collect(range(6, 0))
            ->map(fn (int $mundur): int => $perTanggal[today()->subDays($mundur)->toDateString()] ?? 0)
            ->all();
    }

    public static function rupiah(int $nominal): string
    {
        return 'Rp '.number_format($nominal, 0, ',', '.');
    }
}
